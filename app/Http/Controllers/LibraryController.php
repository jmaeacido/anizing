<?php

namespace App\Http\Controllers;

use App\Models\Anime;
use Illuminate\Http\Request;

class LibraryController extends Controller
{
    public function index(Request $request)
    {
        $bookmarks = $request->user()->bookmarks()->withCount('episodes')->latest('bookmarks.created_at')->get();
        $history = $request->user()->watchProgress()->with('episode.season.anime')->latest('updated_at')->limit(30)->get();

        return view('library.index', compact('bookmarks', 'history'));
    }

    public function toggle(Request $request, Anime $anime)
    {
        $result = $request->user()->bookmarks()->toggle($anime->id);
        $saved = count($result['attached']) > 0;

        return back()->with('status', $saved ? 'Added to your library.' : 'Removed from your library.');
    }
}
