@php
    $color = str_starts_with((string) $anime->poster_path, 'gradient:') ? substr($anime->poster_path, 9) : 'violet';
@endphp
<article class="anime-card">
    <a class="poster poster-{{ $color }}" href="{{ route('anime.show', $anime) }}">
        @if ($anime->poster_path && !str_starts_with($anime->poster_path, 'gradient:'))
            <img src="{{ asset('storage/'.$anime->poster_path) }}" alt="{{ $anime->title }} poster">
        @else
            <span class="poster-kana">{{ strtoupper(substr($anime->title, 0, 1)) }}</span>
            <span class="poster-subtitle">{{ $anime->alternate_title ?: 'アニメシリーズ' }}</span>
            <span class="poster-title">{{ $anime->title }}</span>
        @endif
        <span class="play-chip" aria-hidden="true">▶</span>
    </a>
    <div class="card-copy">
        <a class="card-title" href="{{ route('anime.show', $anime) }}">{{ $anime->title }}</a>
        <p>{{ $anime->release_year }} <span>•</span> {{ $anime->episodes_count ?? $anime->episodes()->count() }} episodes</p>
    </div>
</article>
