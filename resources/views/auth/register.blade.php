@extends('layouts.app')
@section('title', 'Create account — Anizing')
@section('content')
<section class="auth-shell">
    <div class="auth-art register-art">
        <span class="eyebrow">You’re invited · 招待状</span>
        <h1>Make this library<br><em>feel like yours.</em></h1>
        <p>Save favorites, continue across devices, and keep a private viewing history.</p>
        <img class="auth-brand-icon" src="{{ asset('android-chrome-512x512.png') }}" alt="" width="512" height="512" aria-hidden="true">
    </div>
    <div class="auth-panel">
        <span class="eyebrow">Create your account · 新規登録</span>
        <h2>Join Anizing</h2>
        <p>This invitation expires {{ $invite->expires_at->diffForHumans() }}.</p>
        <form method="POST" action="{{ route('register', $token) }}" class="form-stack">
            @csrf
            <label>Display name<input type="text" name="name" value="{{ old('name') }}" autocomplete="name" required autofocus></label>
            @error('name')<p class="form-error">{{ $message }}</p>@enderror
            <label>Email address<input type="email" name="email" value="{{ old('email', $invite->email) }}" autocomplete="email" required @readonly($invite->email)></label>
            @error('email')<p class="form-error">{{ $message }}</p>@enderror
            <label>Password<input type="password" name="password" autocomplete="new-password" required><small>At least 10 characters with letters and numbers.</small></label>
            <label>Confirm password<input type="password" name="password_confirmation" autocomplete="new-password" required></label>
            @error('password')<p class="form-error">{{ $message }}</p>@enderror
            <button class="button button-primary button-wide" type="submit">Create account</button>
        </form>
    </div>
</section>
@endsection
