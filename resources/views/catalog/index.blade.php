@extends('layouts.app')
@section('title', 'Discover — Anizing')
@section('content')
<div class="page-shell">
    @if ($featured)
        @php
            $heroColor = str_starts_with((string) $featured->poster_path, 'gradient:') ? substr($featured->poster_path, 9) : 'violet';
        @endphp
        <section class="hero hero-{{ $heroColor }}">
            <div class="hero-copy">
                <span class="eyebrow">Featured series</span>
                <span class="hero-kicker">今週の注目作品</span>
                <h1>{{ $featured->title }}</h1>
                <div class="hero-meta"><span>{{ $featured->release_year }}</span><span>{{ ucfirst($featured->status) }}</span><span>{{ implode(' · ', $featured->genres ?? []) }}</span></div>
                <p>{{ $featured->synopsis }}</p>
                <div class="button-row"><a class="button button-primary" href="{{ route('anime.show', $featured) }}">Explore episodes</a></div>
            </div>
            <div class="hero-japanese" aria-hidden="true">物語の世界</div>
            <img class="hero-brand-mark" src="{{ asset('android-chrome-512x512.png') }}" alt="" width="512" height="512" aria-hidden="true">
            <div class="hero-glyph" aria-hidden="true">{{ strtoupper(substr($featured->title, 0, 1)) }}</div>
        </section>
    @endif

    <form class="search-bar" method="GET" action="{{ route('home') }}">
        <span aria-hidden="true">⌕</span><input type="search" name="q" value="{{ $query }}" placeholder="Search your library" aria-label="Search your library"><button type="submit">Search</button>
    </form>

    @if ($continueWatching->isNotEmpty() && !$query)
        <section class="content-section">
            <div class="section-heading"><div><span class="eyebrow">Pick up where you left off</span><h2>Continue watching</h2></div><a href="{{ route('library') }}">View history</a></div>
            <div class="continue-grid">
                @foreach ($continueWatching as $item)
                    @php
                        $percent = $item->duration_seconds > 0 ? min(100, round($item->position_seconds / $item->duration_seconds * 100)) : 0;
                    @endphp
                    <a class="continue-card" href="{{ route('watch', $item->episode) }}">
                        <div class="continue-art poster-{{ str_starts_with((string) $item->episode->season->anime->poster_path, 'gradient:') ? substr($item->episode->season->anime->poster_path, 9) : 'violet' }}"><span>▶</span></div>
                        <div><strong>{{ $item->episode->season->anime->title }}</strong><p>Episode {{ $item->episode->number }} · {{ $item->episode->title }}</p><div class="progress"><i style="width: {{ $percent }}%"></i></div></div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <section class="content-section">
        <div class="section-heading"><div><span class="eyebrow">{{ $query ? 'Search results' : 'Your collection' }}</span><h2>{{ $query ? 'Matching “'.$query.'”' : 'Latest additions' }}</h2></div><span>{{ $animes->total() }} titles</span></div>
        @if ($animes->isEmpty())
            <div class="empty-state"><div>⌕</div><h3>No anime found</h3><p>Try another title or add a series to the catalog.</p></div>
        @else
            <div class="anime-grid">@foreach ($animes as $anime)<x-anime-card :anime="$anime" />@endforeach</div>
            @if ($animes->hasPages())<div class="pagination">@if ($animes->onFirstPage())<span>Previous</span>@else<a href="{{ $animes->previousPageUrl() }}">Previous</a>@endif <b>Page {{ $animes->currentPage() }} of {{ $animes->lastPage() }}</b> @if ($animes->hasMorePages())<a href="{{ $animes->nextPageUrl() }}">Next</a>@else<span>Next</span>@endif</div>@endif
        @endif
    </section>
</div>
@endsection
