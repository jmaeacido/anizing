@php
    $posterUrl = $anime->poster_path && !str_starts_with($anime->poster_path, 'gradient:')
        ? ((str_starts_with($anime->poster_path, 'https://') || str_starts_with($anime->poster_path, 'http://')) ? $anime->poster_path : asset('storage/'.$anime->poster_path))
        : null;
    $episodeTotal = $anime->episode_count ?: ($anime->episodes_count ?? null);
@endphp
<article class="anime-card">
    <a class="poster" href="{{ route('anime.show', $anime) }}">
        @if ($posterUrl)
            <img src="{{ $posterUrl }}" alt="{{ $anime->title }} poster" loading="lazy" width="284" height="402">
        @else
            <span class="poster-fallback">{{ strtoupper(substr($anime->title, 0, 1)) }}</span>
        @endif
        <span class="media-badge">Anime</span>
        <span class="episode-badge">{{ $episodeTotal ? 'EP '.$episodeTotal : ucfirst($anime->status) }}</span>
        <span class="language-badge">{{ $anime->streaming_links ? 'Official' : ($anime->subtype ?: 'Series') }}</span>
        <span class="poster-play" aria-hidden="true">▶</span>
    </a>
    <div class="card-copy">
        <a class="card-title" href="{{ route('anime.show', $anime) }}">{{ $anime->title }}</a>
        <p>{{ $anime->release_year ?: 'TBA' }} · {{ $anime->subtype ?: 'Anime' }} @if ($anime->rating)<span>★ {{ number_format((float) $anime->rating, 1) }}</span>@endif</p>
    </div>
</article>
