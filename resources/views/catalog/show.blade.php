@extends('layouts.app')
@section('title', $anime->title.' — AniZing')
@section('content')
<div class="detail-hero">
    @if ($anime->backdrop_path && !str_starts_with($anime->backdrop_path, 'gradient:'))<img class="detail-backdrop" src="{{ $anime->backdrop_path }}" alt="">@endif
    <div class="detail-overlay"></div>
    <div class="detail-inner">
        <div class="detail-poster poster">
            @if ($anime->poster_path && !str_starts_with($anime->poster_path, 'gradient:'))<img src="{{ $anime->poster_path }}" alt="{{ $anime->title }} poster">@else<span class="poster-fallback">{{ strtoupper(substr($anime->title, 0, 1)) }}</span>@endif
        </div>
        <div class="detail-copy">
            <span class="eyebrow">{{ $anime->subtype ?: 'Anime' }} · {{ ucfirst($anime->status) }}</span>
            <h1>{{ $anime->title }}</h1>
            @if ($anime->alternate_title)<p class="alternate-title">{{ $anime->alternate_title }}</p>@endif
            <div class="hero-meta"><span>{{ $anime->release_year ?: 'TBA' }}</span>@if ($anime->episode_count)<span>{{ $anime->episode_count }} episodes</span>@endif @if ($anime->rating)<span>★ {{ number_format((float) $anime->rating, 1) }}/10</span>@endif @foreach (array_slice($anime->genres ?? [], 0, 4) as $genre)<span>{{ $genre }}</span>@endforeach</div>
            <p>{{ $anime->synopsis ?: 'Synopsis unavailable.' }}</p>
            <div class="button-row">
                @php
                    $first = $anime->seasons->flatMap->episodes->first();
                @endphp
                @if ($first)<a class="button button-primary" href="{{ route('watch', $first) }}">▶ Watch episode 1</a>@endif
                @foreach (array_slice($anime->streaming_links ?? [], 0, 3) as $stream)
                    <a class="button button-provider" href="{{ $stream['url'] }}" target="_blank" rel="noopener noreferrer">Watch on {{ $stream['provider'] }}</a>
                @endforeach
                <form method="POST" action="{{ route('bookmark.toggle', $anime) }}">@csrf<button class="button button-secondary" type="submit">{{ $bookmarked ? '✓ In my library' : '+ Add to library' }}</button></form>
            </div>
        </div>
    </div>
</div>

<div class="page-shell narrow-shell">
    @if ($catalogNotice)<div class="catalog-notice" role="status">{{ $catalogNotice }}</div>@endif
    @if (auth()->user()->is_admin)
        <section class="source-admin-panel">
            <div>
                <span class="eyebrow">Admin source manager</span>
                <h2>Connect a Bilibili episode</h2>
                <p>Paste a Bilibili video URL, <code>BV</code> ID, bangumi episode URL, or numeric episode ID. AniZing will play it on the watch page.</p>
            </div>
            <form class="source-form" method="POST" action="{{ route('admin.episode-sources.store', $anime) }}">
                @csrf
                <label>Season <input type="number" name="season_number" min="1" max="255" value="{{ old('season_number', 1) }}" required></label>
                <label>Episode <input type="number" name="episode_number" min="1" max="65535" value="{{ old('episode_number', 1) }}" required></label>
                <label class="source-title">Episode title <input type="text" name="title" maxlength="255" value="{{ old('title') }}" placeholder="Episode 1"></label>
                <label class="source-url">Bilibili source <input type="text" name="source" maxlength="500" value="{{ old('source') }}" placeholder="https://www.bilibili.com/video/BV..." required></label>
                <button class="button button-primary" type="submit">Connect episode</button>
            </form>
            @if ($errors->any())
                <div class="source-errors" role="alert">{{ $errors->first() }}</div>
            @endif
        </section>
    @endif
    @forelse ($anime->seasons as $season)
        <section class="content-section episode-section">
            <div class="panel-heading"><div><span class="eyebrow">Season {{ $season->number }}</span><h2>{{ $season->title ?: 'Episodes' }}</h2></div><span>{{ $season->episodes->count() }} episodes</span></div>
            <div class="episode-list">
                @foreach ($season->episodes as $episode)
                    @php
                        $watched = $progress->get($episode->id);
                        $percent = $watched && $watched->duration_seconds > 0 ? min(100, round($watched->position_seconds / $watched->duration_seconds * 100)) : 0;
                    @endphp
                    <a class="episode-row" href="{{ route('watch', $episode) }}"><span class="episode-number">{{ str_pad($episode->number, 2, '0', STR_PAD_LEFT) }}</span><div class="episode-copy"><strong>{{ $episode->title }}</strong><p>{{ $episode->synopsis }}</p>@if ($watched)<div class="progress"><i style="width: {{ $percent }}%"></i></div>@endif</div><span class="episode-duration">{{ $episode->duration_seconds ? floor($episode->duration_seconds / 60).' min' : '—' }}</span><span class="row-play">▶</span></a>
                @endforeach
            </div>
        </section>
    @empty
        <section class="availability-panel">
            <img src="{{ asset('favicon-128x128.png') }}" alt="" width="82" height="82">
            <div><span class="eyebrow">Playback availability</span><h2>Choose an official provider</h2><p>AniZing supplies discovery, bookmarks, and history. For this title, playback remains with the authorized services listed above.</p></div>
        </section>
    @endforelse
</div>
@endsection
