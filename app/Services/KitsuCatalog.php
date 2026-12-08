<?php

namespace App\Services;

use App\Models\Anime;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class KitsuCatalog
{
    private const PER_PAGE = 20;

    /** @param array{q: string, status: string, genre: string, type: string, order: string} $filters */
    public function browse(array $filters, int $page): LengthAwarePaginator
    {
        $page = max(1, $page);
        $query = [
            'page' => [
                'limit' => self::PER_PAGE,
                'offset' => ($page - 1) * self::PER_PAGE,
            ],
            'include' => 'categories',
            'sort' => $filters['order'],
        ];

        if ($filters['q'] !== '') {
            $query['filter']['text'] = $filters['q'];
        }
        if ($filters['status'] !== '') {
            $query['filter']['status'] = $filters['status'];
        }
        if ($filters['genre'] !== '') {
            $query['filter']['categories'] = $filters['genre'];
        }
        if ($filters['type'] !== '') {
            $query['filter']['subtype'] = $filters['type'];
        }

        $cacheKey = 'kitsu.browse.'.hash('sha256', json_encode($query, JSON_THROW_ON_ERROR));
        $payload = Cache::flexible($cacheKey, [900, 3600], fn (): array => $this->request('anime', $query));
        $items = $this->persist($payload);
        $total = (int) data_get($payload, 'meta.count', $items->count());

        return new LengthAwarePaginator(
            $items,
            $total,
            self::PER_PAGE,
            $page,
            ['path' => url('/'), 'query' => request()->query()],
        );
    }

    public function rankings(string $period): Collection
    {
        $endpoint = 'anime';
        $query = ['page' => ['limit' => 10]];

        if ($period === 'weekly') {
            $endpoint = 'trending/anime';
            $query = [];
        } elseif ($period === 'monthly') {
            $query['sort'] = '-userCount';
        } else {
            $query['sort'] = '-averageRating';
        }

        $payload = Cache::flexible(
            "kitsu.rankings.{$period}",
            [1800, 7200],
            fn (): array => $this->request($endpoint, $query),
        );

        return $this->persist($payload)->take(10)->values();
    }

    public function refresh(Anime $anime): Anime
    {
        if ($anime->source !== 'kitsu' || $anime->external_id === null) {
            return $anime;
        }

        $payload = Cache::flexible(
            "kitsu.anime.{$anime->external_id}",
            [1800, 86400],
            fn (): array => $this->request("anime/{$anime->external_id}", [
                'include' => 'categories,streamingLinks',
            ]),
        );

        $this->persist($payload);

        return $anime->refresh();
    }

    /** @param array<string, mixed> $query */
    private function request(string $endpoint, array $query = []): array
    {
        return Http::baseUrl((string) config('services.kitsu.base_url'))
            ->accept('application/vnd.api+json')
            ->withHeaders(['User-Agent' => 'AniZing/1.0 (https://anizing.kaila-app.com)'])
            ->connectTimeout(3)
            ->timeout(12)
            ->get($endpoint, $query)
            ->throw()
            ->json();
    }

    /** @param array<string, mixed> $payload */
    private function persist(array $payload): Collection
    {
        $records = data_get($payload, 'data', []);
        if (isset($records['id'])) {
            $records = [$records];
        }

        $included = collect(data_get($payload, 'included', []));
        $categories = $included
            ->where('type', 'categories')
            ->mapWithKeys(fn (array $item): array => [(string) $item['id'] => (string) data_get($item, 'attributes.title')]);
        $streamingLinks = $included
            ->where('type', 'streamingLinks')
            ->keyBy(fn (array $item): string => (string) $item['id']);

        return collect($records)->map(function (array $record) use ($categories, $streamingLinks): Anime {
            $attributes = (array) data_get($record, 'attributes', []);
            $externalId = (string) $record['id'];
            $title = (string) ($attributes['canonicalTitle'] ?? data_get($attributes, 'titles.en') ?? "Anime {$externalId}");
            $categoryIds = collect(data_get($record, 'relationships.categories.data', []))->pluck('id')->map(fn ($id): string => (string) $id);
            $genres = $categoryIds->map(fn (string $id): ?string => $categories->get($id))->filter()->unique()->take(5)->values()->all();
            $linkIds = collect(data_get($record, 'relationships.streamingLinks.data', []))->pluck('id')->map(fn ($id): string => (string) $id);
            $links = $linkIds->map(function (string $id) use ($streamingLinks): ?array {
                $item = $streamingLinks->get($id);
                $url = (string) data_get($item, 'attributes.url');

                if ($this->webUrl($url) === null) {
                    return null;
                }

                return [
                    'provider' => $this->providerName($url),
                    'url' => $url,
                    'subs' => collect(data_get($item, 'attributes.subs', []))->values()->all(),
                    'dubs' => collect(data_get($item, 'attributes.dubs', []))->values()->all(),
                ];
            })->filter()->values()->all();

            $values = [
                'title' => $title,
                'slug' => Str::slug($title).'-'.$externalId,
                'alternate_title' => data_get($attributes, 'titles.ja_jp') ?: data_get($attributes, 'titles.en_jp'),
                'synopsis' => $attributes['synopsis'] ?? $attributes['description'] ?? null,
                'poster_path' => $this->webUrl(data_get($attributes, 'posterImage.large') ?: data_get($attributes, 'posterImage.original')),
                'backdrop_path' => $this->webUrl(data_get($attributes, 'coverImage.large') ?: data_get($attributes, 'coverImage.original')),
                'status' => $this->status((string) ($attributes['status'] ?? '')),
                'subtype' => strtoupper((string) ($attributes['subtype'] ?? $attributes['showType'] ?? '')) ?: null,
                'episode_count' => $attributes['episodeCount'] ?? null,
                'release_year' => filled($attributes['startDate'] ?? null) ? (int) substr((string) $attributes['startDate'], 0, 4) : null,
                'rating' => is_numeric($attributes['averageRating'] ?? null) ? round(((float) $attributes['averageRating']) / 10, 2) : null,
                'popularity_rank' => $attributes['popularityRank'] ?? null,
                'rating_rank' => $attributes['ratingRank'] ?? null,
                'source_updated_at' => $attributes['updatedAt'] ?? null,
            ];

            if ($genres !== []) {
                $values['genres'] = $genres;
            }
            if ($links !== []) {
                $values['streaming_links'] = $links;
            }

            return Anime::updateOrCreate(
                ['source' => 'kitsu', 'external_id' => $externalId],
                $values,
            );
        });
    }

    private function status(string $status): string
    {
        return match ($status) {
            'current' => 'ongoing',
            'finished' => 'finished',
            'tba', 'unreleased', 'upcoming' => 'upcoming',
            default => $status !== '' ? $status : 'unknown',
        };
    }

    private function providerName(string $url): string
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));

        return match (true) {
            str_contains($host, 'crunchyroll') => 'Crunchyroll',
            str_contains($host, 'netflix') => 'Netflix',
            str_contains($host, 'hulu') => 'Hulu',
            str_contains($host, 'hidive') => 'HIDIVE',
            str_contains($host, 'amazon') => 'Prime Video',
            str_contains($host, 'funimation') => 'Funimation',
            default => Str::headline(Str::before($host, '.')) ?: 'Official stream',
        };
    }

    private function webUrl(mixed $value): ?string
    {
        $url = is_string($value) ? $value : '';
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        return filter_var($url, FILTER_VALIDATE_URL) !== false && in_array($scheme, ['http', 'https'], true)
            ? $url
            : null;
    }
}
