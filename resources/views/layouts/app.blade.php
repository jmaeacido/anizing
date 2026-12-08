<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex,nofollow,noarchive">
    <title>@yield('title', 'Anizing')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="ambient ambient-one"></div>
    <div class="ambient ambient-two"></div>
    <header class="site-header">
        <a class="brand" href="{{ auth()->check() ? route('home') : route('login') }}" aria-label="Anizing home">
            <span class="brand-mark"><i></i><i></i></span>
            <span class="brand-lockup"><b>ANIZING</b><small>アニジング</small></span>
        </a>
        @auth
            <nav class="primary-nav" aria-label="Primary navigation">
                <a class="{{ request()->routeIs('home', 'anime.*', 'watch') ? 'active' : '' }}" href="{{ route('home') }}"><span>Discover</span><small>発見</small></a>
                <a class="{{ request()->routeIs('library') ? 'active' : '' }}" href="{{ route('library') }}"><span>My library</span><small>ライブラリ</small></a>
            </nav>
            <div class="account-menu">
                <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                <span class="account-name">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="text-button" type="submit">Sign out</button></form>
            </div>
        @endauth
    </header>

    @if (session('status'))
        <div class="toast" role="status">{{ session('status') }}</div>
    @endif

    <main>@yield('content')</main>
    <footer class="site-footer"><span>ANIZING <small>アニジング</small></span><p>Your private anime library.</p></footer>
    @stack('scripts')
</body>
</html>
