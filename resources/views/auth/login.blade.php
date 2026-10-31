@extends('auth.layout')

@section('title', 'Sign in')

@section('content')
    <div class="auth-kicker"><span class="auth-kicker-line"></span> WELCOME BACK</div>
    <h2 class="auth-title">Sign in to your<br>workspace.</h2>
    <p class="auth-subtitle">Access the agricultural price monitoring dashboard.</p>

    @if (session('status'))
        <div class="auth-success" role="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="auth-error-banner" role="alert">
            <strong>We couldn’t sign you in.</strong>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <form class="auth-form" method="POST" action="{{ route('login.store') }}">
        @csrf
        <label class="auth-field">
            <span>Email address</span>
            <span class="auth-input-wrap">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="username" maxlength="255" required autofocus>
            </span>
        </label>
        <label class="auth-field">
            <span>Password</span>
            <span class="auth-input-wrap">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3m-4 5v2"/></svg>
                <input type="password" name="password" placeholder="Enter your password" autocomplete="current-password" required>
            </span>
        </label>
        <button class="auth-submit" type="submit">Sign in <span aria-hidden="true">→</span></button>
    </form>

    <div class="auth-switch"><span>New to AgriWatch?</span> <a href="{{ route('register') }}">Create an account <span aria-hidden="true">→</span></a></div>
    <div class="auth-note"><span class="auth-note-icon" aria-hidden="true">i</span><span>Prices shown in this prototype are illustrative samples, not live official data.</span></div>
@endsection
