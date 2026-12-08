@extends('layouts.app')
@section('title', $episode->season->anime->title.' Episode '.$episode->number.' — Anizing')
@section('content')
<div class="watch-page">
    <div class="player-wrap">
        @if ($episode->video_path)
            <video id="anime-player" controls playsinline preload="metadata" data-progress-url="{{ route('watch.progress', $episode) }}" data-start="{{ $progress?->position_seconds ?? 0 }}"><source src="{{ route('stream', $episode) }}"></video>
        @elseif ($embedUrl)
            <iframe id="external-player" class="external-player" src="{{ $embedUrl }}" title="{{ $episode->season->anime->title }} episode {{ $episode->number }} on Bilibili" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen referrerpolicy="same-origin" data-progress-url="{{ route('watch.progress', $episode) }}" data-start="{{ $progress?->position_seconds ?? 0 }}" data-duration="{{ $episode->duration_seconds ?: 1440 }}"></iframe>
        @else
            <div class="missing-media"><img class="missing-brand-icon" src="{{ asset('favicon-128x128.png') }}" alt="" width="128" height="128"><span class="eyebrow">Media not connected</span><h2>This demo episode has no video file yet.</h2><p>Place an authorized browser-compatible file in <code>storage/app/private/media</code> and set the episode’s <code>video_path</code> to <code>media/filename.mp4</code>.</p></div>
        @endif
    </div>
    <div class="watch-meta">
        <div><a class="back-link" href="{{ route('anime.show', $episode->season->anime) }}">Back to {{ $episode->season->anime->title }}</a><span class="eyebrow">Season {{ $episode->season->number }} · Episode {{ $episode->number }}</span><h1>{{ $episode->title }}</h1><p>{{ $episode->synopsis }}</p></div>
        <div class="episode-nav">@if ($previous)<a class="button button-secondary" href="{{ route('watch', $previous) }}">Previous episode</a>@endif @if ($next)<a class="button button-primary" href="{{ route('watch', $next) }}">Next episode</a>@endif</div>
    </div>
    @if ($embedUrl)
        <p class="external-player-note">Playback is provided by Bilibili. Bilibili controls availability, region access, subtitles, and player behavior.</p>
    @endif
</div>
@endsection
@if ($episode->video_path || $embedUrl)
    @push('scripts')
        <script src="{{ asset('js/player.js') }}" defer></script>
    @endpush
@endif
