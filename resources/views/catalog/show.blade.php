@extends('layouts.app')
@section('title', $anime->title.' — Anizing')
@section('content')
@php
    $color = str_starts_with((string) $anime->poster_path, 'gradient:') ? substr($anime->poster_path, 9) : 'violet';
@endphp
<div class="detail-hero detail-{{ $color }}">
    <div class="detail-inner">
        <div class="detail-poster poster poster-{{ $color }}"><span class="poster-kana">{{ strtoupper(substr($anime->title, 0, 1)) }}</span><span class="poster-title">{{ $anime->title }}</span></div>
        <div class="detail-copy">
            <span class="eyebrow">{{ ucfirst($anime->status) }} series</span><h1>{{ $anime->title }}</h1>
            @if ($anime->alternate_title)<p class="alternate-title">{{ $anime->alternate_title }}</p>@endif
            <div class="hero-meta"><span>{{ $anime->release_year }}</span>@foreach ($anime->genres ?? [] as $genre)<span>{{ $genre }}</span>@endforeach</div>
            <p>{{ $anime->synopsis }}</p>
            <div class="button-row">
                @php
                    $first = $anime->seasons->flatMap->episodes->first();
                @endphp
                @if ($first)<a class="button button-primary" href="{{ route('watch', $first) }}">Watch episode 1</a>@endif
                <form method="POST" action="{{ route('bookmark.toggle', $anime) }}">@csrf<button class="button button-secondary" type="submit">{{ $bookmarked ? '✓ In my library' : '+ Add to library' }}</button></form>
            </div>
        </div>
    </div>
</div>
<div class="page-shell narrow-shell">
    @foreach ($anime->seasons as $season)
        <section class="content-section episode-section">
            <div class="section-heading"><div><span class="eyebrow">Season {{ $season->number }}</span><h2>{{ $season->title ?: 'Episodes' }}</h2></div><span>{{ $season->episodes->count() }} episodes</span></div>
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
    @endforeach
</div>
@endsection
