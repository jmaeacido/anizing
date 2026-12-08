<?php

namespace Tests\Feature;

use App\Models\Anime;
use App\Models\Episode;
use App\Models\Season;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class LibraryFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private function episode(): Episode
    {
        $anime = Anime::create(['title' => 'Test Series', 'slug' => 'test-series']);
        $season = Season::create(['anime_id' => $anime->id, 'number' => 1]);

        return Episode::create(['season_id' => $season->id, 'number' => 1, 'title' => 'Pilot', 'duration_seconds' => 1000]);
    }

    public function test_user_can_toggle_a_bookmark(): void
    {
        $user = User::factory()->create();
        $episode = $this->episode();
        $this->actingAs($user)->post('/anime/test-series/bookmark')->assertRedirect();
        $this->assertDatabaseHas('bookmarks', ['user_id' => $user->id, 'anime_id' => $episode->season->anime_id]);
        $this->actingAs($user)->post('/anime/test-series/bookmark')->assertRedirect();
        $this->assertDatabaseMissing('bookmarks', ['user_id' => $user->id, 'anime_id' => $episode->season->anime_id]);
    }

    public function test_progress_is_saved_and_marks_episode_complete_at_ninety_percent(): void
    {
        $user = User::factory()->create();
        $episode = $this->episode();
        $this->actingAs($user)->putJson("/watch/{$episode->id}/progress", ['position_seconds' => 905, 'duration_seconds' => 1000])
            ->assertOk()->assertJson(['saved' => true, 'completed' => true]);
        $this->assertDatabaseHas('watch_progress', ['user_id' => $user->id, 'episode_id' => $episode->id, 'position_seconds' => 905]);
    }

    public function test_stream_endpoint_rejects_episode_without_media(): void
    {
        $user = User::factory()->create();
        $episode = $this->episode();
        $this->actingAs($user)->get("/stream/{$episode->id}")->assertNotFound();
    }

    public function test_authenticated_catalog_detail_library_and_player_pages_render(): void
    {
        $user = User::factory()->create();
        $episode = $this->episode();
        Http::preventStrayRequests();
        Http::fake([
            'kitsu.io/api/edge/*' => Http::response(['data' => [], 'meta' => ['count' => 0]]),
        ]);

        $this->actingAs($user)->get('/')->assertOk()->assertSee('Latest releases');
        $this->actingAs($user)->get('/anime/test-series')->assertOk()->assertSee('Pilot');
        $this->actingAs($user)->get('/library')->assertOk()->assertSee('My library');
        $this->actingAs($user)->get("/watch/{$episode->id}")->assertOk()->assertSee('Media not connected');
    }
}
