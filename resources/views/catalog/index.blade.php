@extends('layouts.app')
@section('title', 'Discover anime — AniZing')
@section('content')
<div class="catalog-shell">
    @if ($catalogNotice)
        <div class="catalog-notice" role="status">{{ $catalogNotice }}</div>
    @endif

    @if ($continueWatching->isNotEmpty() && !$filters['q'])
        <section class="continue-section">
            <div class="panel-heading"><h2>Continue watching</h2><a href="{{ route('library') }}">View history</a></div>
            <div class="continue-grid">
                @foreach ($continueWatching as $item)
                    @php
                        $percent = $item->duration_seconds > 0 ? min(100, round($item->position_seconds / $item->duration_seconds * 100)) : 0;
                        $continuePoster = $item->episode->season->anime->poster_path;
                    @endphp
                    <a class="continue-card" href="{{ route('watch', $item->episode) }}">
                        <div class="continue-art">
                            @if ($continuePoster && (str_starts_with($continuePoster, 'https://') || str_starts_with($continuePoster, 'http://')))
                                <img src="{{ $continuePoster }}" alt="">
                            @endif
                            <span>▶</span>
                        </div>
                        <div><strong>{{ $item->episode->season->anime->title }}</strong><p>Episode {{ $item->episode->number }} · {{ $item->episode->title }}</p><div class="progress"><i style="width: {{ $percent }}%"></i></div></div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <div class="catalog-layout">
        <section class="catalog-main">
            <div class="panel-heading release-heading">
                <div>
                    <span class="eyebrow">{{ $filters['q'] ? 'Catalog search' : 'Updated from Kitsu' }}</span>
                    <h1>{{ $filters['q'] ? 'Results for “'.$filters['q'].'”' : 'Latest releases' }}</h1>
                </div>
                <span>{{ number_format($animes->total()) }} titles</span>
            </div>

            @if ($animes->isEmpty())
                <div class="empty-state"><img src="{{ asset('favicon-128x128.png') }}" alt="" width="88" height="88"><h2>No anime found</h2><p>Try a broader title or reset the catalog filters.</p><a class="button button-primary" href="{{ route('home') }}">Reset filters</a></div>
            @else
                <div class="anime-grid">
                    @foreach ($animes as $anime)
                        <x-anime-card :anime="$anime" />
                    @endforeach
                </div>

                @if ($animes->hasPages())
                    <nav class="pagination" aria-label="Catalog pages">
                        @if ($animes->onFirstPage())<span>Previous</span>@else<a href="{{ $animes->previousPageUrl() }}">Previous</a>@endif
                        <b>Page {{ $animes->currentPage() }} of {{ $animes->lastPage() }}</b>
                        @if ($animes->hasMorePages())<a href="{{ $animes->nextPageUrl() }}">Next</a>@else<span>Next</span>@endif
                    </nav>
                @endif
            @endif
        </section>

        <aside class="catalog-sidebar">
            <section class="sidebar-panel filter-panel">
                <div class="sidebar-title"><h2>Find your next anime</h2><span>絞り込み</span></div>
                <form method="GET" action="{{ route('home') }}" class="filter-form">
                    <label>Title<input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Anime title"></label>
                    <div class="filter-grid">
                        <label>Genre<select name="genre"><option value="">All genres</option>@foreach (['action' => 'Action', 'adventure' => 'Adventure', 'comedy' => 'Comedy', 'drama' => 'Drama', 'fantasy' => 'Fantasy', 'romance' => 'Romance', 'science-fiction' => 'Sci-Fi', 'slice-of-life' => 'Slice of life', 'sports' => 'Sports', 'supernatural' => 'Supernatural'] as $value => $label)<option value="{{ $value }}" @selected($filters['genre'] === $value)>{{ $label }}</option>@endforeach</select></label>
                        <label>Status<select name="status"><option value="">All statuses</option><option value="current" @selected($filters['status'] === 'current')>Currently airing</option><option value="finished" @selected($filters['status'] === 'finished')>Finished</option><option value="upcoming" @selected($filters['status'] === 'upcoming')>Upcoming</option></select></label>
                        <label>Type<select name="type"><option value="">All types</option>@foreach (['TV', 'movie', 'OVA', 'ONA', 'special', 'music'] as $type)<option value="{{ $type }}" @selected($filters['type'] === $type)>{{ strtoupper($type) }}</option>@endforeach</select></label>
                        <label>Order<select name="order"><option value="-startDate" @selected($filters['order'] === '-startDate')>Newest</option><option value="-averageRating" @selected($filters['order'] === '-averageRating')>Top rated</option><option value="-userCount" @selected($filters['order'] === '-userCount')>Most popular</option><option value="canonicalTitle" @selected($filters['order'] === 'canonicalTitle')>Title A–Z</option></select></label>
                    </div>
                    <button class="filter-submit" type="submit">⌕ Search catalog</button>
                </form>
            </section>

            <section class="sidebar-panel ranking-panel">
                <div class="ranking-tabs">
                    @foreach (['weekly' => 'Weekly', 'monthly' => 'Popular', 'all' => 'All time'] as $value => $label)
                        <a class="{{ $rankingPeriod === $value ? 'active' : '' }}" href="{{ route('home', array_merge(request()->except(['rank', 'page']), ['rank' => $value])) }}">{{ $label }}</a>
                    @endforeach
                </div>
                <div class="ranking-list">
                    @forelse ($rankings as $rank => $anime)
                        <a class="ranking-row" href="{{ route('anime.show', $anime) }}">
                            <span class="rank-number">{{ $rank + 1 }}</span>
                            <div class="rank-poster">@if ($anime->poster_path && !str_starts_with($anime->poster_path, 'gradient:'))<img src="{{ $anime->poster_path }}" alt="">@endif</div>
                            <div><strong>{{ $anime->title }}</strong><p>{{ implode(', ', array_slice($anime->genres ?? [], 0, 3)) ?: ($anime->subtype ?: 'Anime') }}</p>@if ($anime->rating)<span class="rating">★ {{ number_format((float) $anime->rating, 1) }}</span>@endif</div>
                        </a>
                    @empty
                        <p class="empty-inline">Rankings will appear when the live catalog reconnects.</p>
                    @endforelse
                </div>
            </section>
        </aside>
    </div>
</div>
@endsection
