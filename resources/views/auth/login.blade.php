@extends('layouts.app')
@section('title', 'Sign in — Anizing')
@section('content')
<section class="auth-shell">
    <div class="auth-art">
        <span class="eyebrow">Your watchlist, uninterrupted · 視聴リスト</span>
        <h1>Every story,<br><em>right where you left it.</em></h1>
        <p>Anizing is a private, invitation-only home for your personal anime collection.</p>
        <img class="auth-brand-icon" src="{{ asset('android-chrome-512x512.png') }}" alt="" width="512" height="512" aria-hidden="true">
    </div>
    <div class="auth-panel">
        <span class="eyebrow">Welcome back · おかえりなさい</span>
        <h2>Sign in to Anizing</h2>
        <p>Use the account created from your invitation.</p>
        <form method="POST" action="{{ route('login') }}" class="form-stack">
            @csrf
            <label>Email address<input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus></label>
            @error('email')<p class="form-error">{{ $message }}</p>@enderror
            <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
            @error('password')<p class="form-error">{{ $message }}</p>@enderror
            <label class="check-row"><input type="checkbox" name="remember" value="1"><span>Keep me signed in</span></label>
            <button class="button button-primary button-wide" type="submit">Sign in</button>
        </form>
        <p class="auth-note">New accounts require a private invitation link.</p>
    </div>
</section>
@endsection
