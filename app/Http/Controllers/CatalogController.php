<?php

namespace App\Http\Controllers;

use App\Models\Anime;
use App\Services\KitsuCatalog;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Throwable;

class CatalogController extends Controller
{
    public function index(Request $request, KitsuCatalog $catalog)
    {
        $filters = [
            'q' => Str::limit(trim((string) $request->query('q')), 100, ''),
            'status' => $this->allowed($request, 'status', ['current', 'finished', 'upcoming']) ?: ($request->has('status') ? '' : 'current'),
            'genre' => $this->allowed($request, 'genre', ['action', 'adventure', 'comedy', 'drama', 'fantasy', 'romance', 'science-fiction', 'slice-of-life', 'sports', 'supernatural']),
            'type' => $this->allowed($request, 'type', ['TV', 'movie', 'OVA', 'ONA', 'special', 'music']),
            'order' => $this->allowed($request, 'order', ['-startDate', '-averageRating', '-userCount', 'canonicalTitle']) ?: '-startDate',
        ];
        $rankingPeriod = $this->allowed($request, 'rank', ['weekly', 'monthly', 'all']) ?: 'weekly';
        $catalogNotice = null;

        try {
            $animes = $catalog->browse($filters, $request->integer('page', 1));
            $rankings = $catalog->rankings($rankingPeriod);
        } catch (Throwable $exception) {
            report($exception);
            $catalogNotice = 'Live catalog updates are temporarily unavailable. Showing the most recently cached AniZing titles.';
            $animes = $this->fallbackCatalog($filters);
            $rankings = Anime::query()->whereNotNull('rating')->orderByDesc('rating')->limit(10)->get();
        }

        $continueWatching = $request->user()?->watchProgress()
            ->whereNull('completed_at')
            ->where('position_seconds', '>', 0)
            ->with('episode.season.anime')
            ->latest('updated_at')->limit(8)->get() ?? collect();

        return view('catalog.index', compact('animes', 'rankings', 'rankingPeriod', 'continueWatching', 'filters', 'catalogNotice'));
    }

    public function show(Request $request, Anime $anime, KitsuCatalog $catalog)
    {
        $catalogNotice = null;
        try {
            $anime = $catalog->refresh($anime);
        } catch (Throwable $exception) {
            report($exception);
            $catalogNotice = 'Live provider information could not be refreshed. Showing saved details.';
        }

        $anime->load(['seasons.episodes']);
        $bookmarked = $request->user()->bookmarks()->whereKey($anime->id)->exists();
        $progress = $request->user()->watchProgress()
            ->whereIn('episode_id', $anime->episodes()->select('episodes.id'))
            ->get()->keyBy('episode_id');

        return view('catalog.show', compact('anime', 'bookmarked', 'progress', 'catalogNotice'));
    }

    private function allowed(Request $request, string $key, array $allowed): string
    {
        $value = (string) $request->query($key);

        return in_array($value, $allowed, true) ? $value : '';
    }

    private function fallbackCatalog(array $filters): LengthAwarePaginator
    {
        return Anime::query()
            ->withCount('episodes')
            ->when($filters['q'], fn ($builder, string $query) => $builder->where(fn ($nested) => $nested
                ->where('title', 'like', "%{$query}%")
                ->orWhere('alternate_title', 'like', "%{$query}%")))
            ->when($filters['status'], fn ($builder, string $status) => $builder->where('status', $status === 'current' ? 'ongoing' : $status))
            ->when($filters['genre'], fn ($builder, string $genre) => $builder->whereJsonContains('genres', Str::headline($genre)))
            ->when($filters['type'], fn ($builder, string $type) => $builder->where('subtype', strtoupper($type)))
            ->latest('source_updated_at')
            ->paginate(20)
            ->withQueryString();
    }
}
