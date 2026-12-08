@extends('layouts.app')
@section('title', 'My library — Anizing')
@section('content')
<div class="page-shell library-page">
    <div class="page-intro"><span class="eyebrow">Saved for you</span><h1>My library</h1><p>Your bookmarked series and recent viewing activity.</p></div>
    <section class="content-section"><div class="section-heading"><div><h2>Bookmarked</h2></div><span>{{ $bookmarks->count() }} titles</span></div>
        @if ($bookmarks->isEmpty())<div class="empty-state"><div>＋</div><h3>Your library is waiting</h3><p>Bookmark a series to keep it close.</p><a class="button button-primary" href="{{ route('home') }}">Browse anime</a></div>@else<div class="anime-grid">@foreach ($bookmarks as $anime)<x-anime-card :anime="$anime" />@endforeach</div>@endif
    </section>
    <section class="content-section"><div class="section-heading"><div><h2>Watch history</h2></div><span>{{ $history->count() }} episodes</span></div>
        <div class="history-list">@forelse ($history as $item)@php
            $percent = $item->duration_seconds > 0 ? min(100, round($item->position_seconds / $item->duration_seconds * 100)) : 0;
        @endphp<a href="{{ route('watch', $item->episode) }}"><span class="history-play">▶</span><div><strong>{{ $item->episode->season->anime->title }}</strong><p>S{{ $item->episode->season->number }} E{{ $item->episode->number }} · {{ $item->episode->title }}</p><div class="progress"><i style="width: {{ $percent }}%"></i></div></div><time>{{ $item->updated_at->diffForHumans() }}</time></a>@empty<div class="empty-inline">Episodes you start will appear here.</div>@endforelse</div>
    </section>
</div>
@endsection
