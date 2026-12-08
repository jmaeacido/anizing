<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex,nofollow,noarchive">
    <meta name="application-name" content="AniZing">
    <meta name="theme-color" content="#061536">
    <title>@yield('title', 'Anizing')</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('favicon-48x48.png') }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon-64x64.png') }}">
    <link rel="icon" type="image/png" sizes="128x128" href="{{ asset('favicon-128x128.png') }}">
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('favicon-256x256.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="{{ auth()->check() ? 'authenticated' : 'guest' }}">
    <header class="site-header">
        <a class="brand" href="{{ auth()->check() ? route('home') : route('login') }}" aria-label="Anizing home">
            <img class="brand-icon" src="{{ asset('favicon-64x64.png') }}" alt="" width="48" height="48">
            <img class="brand-wordmark" src="{{ asset('anizing-wordmark.png') }}" alt="" width="160" height="45">
        </a>
        @auth
            <form class="header-search" method="GET" action="{{ route('home') }}">
                <input type="search" name="q" value="{{ request()->routeIs('home') ? request('q') : '' }}" placeholder="Search anime…" aria-label="Search anime">
                <button type="submit" aria-label="Submit search">⌕</button>
            </form>
            <div class="account-menu">
                <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                <span class="account-name">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="text-button" type="submit">Sign out</button></form>
            </div>
        @endauth
    </header>
    @auth
        <nav class="catalog-nav" aria-label="Catalog navigation">
            <div>
                <a class="{{ request()->routeIs('home') && !request('status') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                <a class="{{ request('status') === 'current' ? 'active' : '' }}" href="{{ route('home', ['status' => 'current']) }}">Latest releases</a>
                <a class="{{ request()->routeIs('library') ? 'active' : '' }}" href="{{ route('library') }}">My library</a>
            </div>
        </nav>
    @endauth

    @if (session('status'))
        <div class="toast" role="status">{{ session('status') }}</div>
    @endif

    <main>@yield('content')</main>
    <footer class="site-footer">
        <span class="footer-brand"><img class="footer-icon" src="{{ asset('favicon-32x32.png') }}" alt="" width="28" height="28"><img class="footer-wordmark" src="{{ asset('anizing-wordmark.png') }}" alt="AniZing" width="128" height="36"></span>
        <p>Catalog metadata from Kitsu · Playback through official providers.</p>
    </footer>
    @stack('scripts')
</body>
</html>
