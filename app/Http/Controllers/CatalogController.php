<?php

namespace App\Http\Controllers;

use App\Models\Anime;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = trim((string) $request->query('q'));
        $animes = Anime::query()
            ->withCount('episodes')
            ->when($query, fn ($builder) => $builder->where(fn ($nested) => $nested
                ->where('title', 'like', "%{$query}%")
                ->orWhere('alternate_title', 'like', "%{$query}%")))
            ->latest('updated_at')
            ->paginate(18)
            ->withQueryString();

        $featured = Anime::query()->where('is_featured', true)->first() ?? $animes->first();
        $continueWatching = $request->user()?->watchProgress()
            ->whereNull('completed_at')
            ->where('position_seconds', '>', 0)
            ->with('episode.season.anime')
            ->latest('updated_at')->limit(8)->get() ?? collect();

        return view('catalog.index', compact('animes', 'featured', 'continueWatching', 'query'));
    }

    public function show(Request $request, Anime $anime)
    {
        $anime->load(['seasons.episodes']);
        $bookmarked = $request->user()->bookmarks()->whereKey($anime->id)->exists();
        $progress = $request->user()->watchProgress()
            ->whereIn('episode_id', $anime->episodes()->select('episodes.id'))
            ->get()->keyBy('episode_id');

        return view('catalog.show', compact('anime', 'bookmarked', 'progress'));
    }
}
