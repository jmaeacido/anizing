<?php

namespace Tests\Feature;

use App\Models\Anime;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CatalogIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_syncs_current_anime_and_renders_live_artwork(): void
    {
        Cache::clear();
        Http::preventStrayRequests();
        Http::fake([
            'kitsu.io/api/edge/anime*' => Http::response($this->catalogPayload()),
            'kitsu.io/api/edge/trending/anime*' => Http::response($this->catalogPayload()),
        ]);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/');

        $response->assertOk()
            ->assertSee('Current Skybound')
            ->assertSee('https://media.kitsu.app/anime/poster_images/100/large.jpg', false)
            ->assertSee('Latest releases');
        $this->assertDatabaseHas('animes', [
            'source' => 'kitsu',
            'external_id' => '100',
            'title' => 'Current Skybound',
            'status' => 'ongoing',
            'episode_count' => 12,
        ]);
        Http::assertSent(fn (Request $request): bool => str_contains($request->url(), 'filter%5Bstatus%5D=current'));
    }

    public function test_detail_page_refreshes_and_renders_official_provider_links(): void
    {
        Cache::clear();
        Http::preventStrayRequests();
        Http::fake([
            'kitsu.io/api/edge/anime/100*' => Http::response($this->catalogPayload(true)),
        ]);
        $user = User::factory()->create();
        $anime = Anime::create([
            'source' => 'kitsu',
            'external_id' => '100',
            'title' => 'Current Skybound',
            'slug' => 'current-skybound-100',
        ]);

        $response = $this->actingAs($user)->get(route('anime.show', $anime));

        $response->assertOk()
            ->assertSee('Watch on Crunchyroll')
            ->assertSee('https://www.crunchyroll.com/current-skybound', false)
            ->assertDontSee('javascript:', false);
        $this->assertSame('Crunchyroll', $anime->fresh()->streaming_links[0]['provider']);
        $this->assertCount(1, $anime->fresh()->streaming_links);
    }

    public function test_catalog_falls_back_to_saved_titles_when_provider_is_unavailable(): void
    {
        Cache::clear();
        Http::preventStrayRequests();
        Http::fake([
            'kitsu.io/api/edge/*' => Http::response(['errors' => [['title' => 'Unavailable']]], 503),
        ]);
        $user = User::factory()->create();
        Anime::create(['title' => 'Saved Offline Anime', 'slug' => 'saved-offline-anime']);

        $response = $this->actingAs($user)->get('/');

        $response->assertOk()
            ->assertSee('Saved Offline Anime')
            ->assertSee('Live catalog updates are temporarily unavailable');
    }

    /** @return array<string, mixed> */
    private function catalogPayload(bool $withStreamingLink = false): array
    {
        $record = [
            'id' => '100',
            'type' => 'anime',
            'attributes' => [
                'canonicalTitle' => 'Current Skybound',
                'titles' => ['ja_jp' => '空の物語'],
                'synopsis' => 'A currently airing test series.',
                'status' => 'current',
                'subtype' => 'TV',
                'episodeCount' => 12,
                'startDate' => '2026-10-03',
                'averageRating' => '86.40',
                'popularityRank' => 8,
                'ratingRank' => 12,
                'updatedAt' => '2026-12-08T10:00:00Z',
                'posterImage' => ['large' => 'https://media.kitsu.app/anime/poster_images/100/large.jpg'],
                'coverImage' => ['large' => 'https://media.kitsu.app/anime/cover_images/100/large.jpg'],
            ],
            'relationships' => [
                'categories' => ['data' => [['type' => 'categories', 'id' => '1']]],
                'streamingLinks' => ['data' => $withStreamingLink ? [['type' => 'streamingLinks', 'id' => '9'], ['type' => 'streamingLinks', 'id' => '10']] : []],
            ],
        ];

        $included = [[
            'id' => '1',
            'type' => 'categories',
            'attributes' => ['title' => 'Adventure'],
        ]];

        if ($withStreamingLink) {
            $included[] = [
                'id' => '9',
                'type' => 'streamingLinks',
                'attributes' => [
                    'url' => 'https://www.crunchyroll.com/current-skybound',
                    'subs' => ['en'],
                    'dubs' => ['ja'],
                ],
            ];
            $included[] = [
                'id' => '10',
                'type' => 'streamingLinks',
                'attributes' => [
                    'url' => 'javascript:alert(1)',
                    'subs' => [],
                    'dubs' => [],
                ],
            ];
        }

        return [
            'data' => $withStreamingLink ? $record : [$record],
            'included' => $included,
            'meta' => ['count' => 1],
        ];
    }
}
