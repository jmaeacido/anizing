<?php

namespace Tests\Feature;

use App\Models\Anime;
use App\Models\Episode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EpisodeSourceTest extends TestCase
{
    use RefreshDatabase;

    private function anime(): Anime
    {
        return Anime::create(['title' => 'Playable Series', 'slug' => 'playable-series']);
    }

    public function test_admin_can_connect_and_watch_a_bilibili_episode(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $anime = $this->anime();

        $response = $this->actingAs($admin)->post(route('admin.episode-sources.store', $anime), [
            'season_number' => 1,
            'episode_number' => 3,
            'title' => 'Electric Beginning',
            'source' => 'https://www.bilibili.com/video/BV1xx411c7mD',
        ]);

        $response->assertRedirect()->assertSessionHas('status', 'Bilibili episode 3 is ready to watch.');
        $this->assertDatabaseHas('episodes', [
            'number' => 3,
            'title' => 'Electric Beginning',
            'video_provider' => 'bilibili',
            'video_external_id' => 'bvid:BV1xx411c7mD',
        ]);

        $episode = Episode::query()->firstOrFail();
        $this->actingAs($admin)->get(route('watch', $episode))
            ->assertOk()
            ->assertSee('https://player.bilibili.com/player.html?bvid=BV1xx411c7mD', false)
            ->assertSee('data-progress-url="'.route('watch.progress', $episode).'"', false)
            ->assertSee('Playback is provided by Bilibili.');
    }

    public function test_non_admin_cannot_connect_an_episode_source(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        $anime = $this->anime();

        $response = $this->actingAs($user)->post(route('admin.episode-sources.store', $anime), [
            'season_number' => 1,
            'episode_number' => 1,
            'source' => 'BV1xx411c7mD',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseCount('episodes', 0);
    }

    public function test_invalid_source_is_rejected_without_creating_an_episode(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $anime = $this->anime();

        $response = $this->actingAs($admin)->from(route('anime.show', $anime))->post(route('admin.episode-sources.store', $anime), [
            'season_number' => 1,
            'episode_number' => 1,
            'source' => 'https://example.com/watch/1',
        ]);

        $response->assertRedirect(route('anime.show', $anime))
            ->assertSessionHasErrors(['source' => 'Enter a Bilibili video URL, BV ID, bangumi episode URL, or episode ID.']);
        $this->assertDatabaseCount('episodes', 0);
    }
}
