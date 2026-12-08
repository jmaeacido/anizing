<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEpisodeSourceRequest;
use App\Models\Anime;
use App\Services\BilibiliSource;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;

class EpisodeSourceController extends Controller
{
    public function store(StoreEpisodeSourceRequest $request, Anime $anime, BilibiliSource $bilibili): RedirectResponse
    {
        $data = $request->validated();
        $source = $bilibili->parse($data['source']);

        if ($source === null) {
            throw ValidationException::withMessages([
                'source' => 'Enter a Bilibili video URL, BV ID, bangumi episode URL, or episode ID.',
            ]);
        }

        $season = $anime->seasons()->firstOrCreate(
            ['number' => $data['season_number']],
            ['title' => 'Season '.$data['season_number']],
        );
        $episodeNumber = $data['episode_number'];

        $season->episodes()->updateOrCreate(
            ['number' => $episodeNumber],
            [
                'title' => $data['title'] ?: 'Episode '.$episodeNumber,
                'video_provider' => 'bilibili',
                'video_external_id' => $bilibili->storageKey($source),
                'published_at' => now(),
            ],
        );

        return back()->with('status', "Bilibili episode {$episodeNumber} is ready to watch.");
    }
}
