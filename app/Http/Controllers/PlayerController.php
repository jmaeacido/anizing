<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWatchProgressRequest;
use App\Models\Episode;
use App\Services\BilibiliSource;
use Illuminate\Http\Request;

class PlayerController extends Controller
{
    public function show(Request $request, Episode $episode, BilibiliSource $bilibili)
    {
        $episode->load('season.anime');
        $progress = $request->user()->watchProgress()->where('episode_id', $episode->id)->first();
        $episodes = $episode->season->anime->episodes()->orderBy('season_id')->orderBy('number')->get();
        $index = $episodes->search(fn ($item) => $item->id === $episode->id);
        $previous = $index !== false && $index > 0 ? $episodes[$index - 1] : null;
        $next = $index !== false && $index < $episodes->count() - 1 ? $episodes[$index + 1] : null;
        $embedUrl = $episode->video_provider === 'bilibili' && $episode->video_external_id
            ? $bilibili->embedUrl($episode->video_external_id)
            : null;

        return view('player.show', compact('episode', 'progress', 'previous', 'next', 'embedUrl'));
    }

    public function progress(StoreWatchProgressRequest $request, Episode $episode)
    {
        $data = $request->validated();
        $completed = $data['duration_seconds'] > 0
            && $data['position_seconds'] / $data['duration_seconds'] >= 0.9;
        $progress = $request->user()->watchProgress()->updateOrCreate(
            ['episode_id' => $episode->id],
            [...$data, 'completed_at' => $completed ? now() : null]
        );

        return response()->json(['saved' => true, 'completed' => $progress->completed_at !== null]);
    }
}
