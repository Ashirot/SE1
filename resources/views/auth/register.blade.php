@extends('auth.layout')

@section('title', 'Create an account')

@section('content')
    <div class="auth-kicker"><span class="auth-kicker-line"></span> GET STARTED</div>
    <h2 class="auth-title">Create your<br>workspace.</h2>
    <p class="auth-subtitle">Set up an account to access the price monitoring dashboard.</p>

    @if ($errors->any())
        <div class="auth-error-banner" role="alert">
            <strong>Please check the details below.</strong>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <form class="auth-form auth-form-register" method="POST" action="{{ route('register.store') }}">
        @csrf
        <label class="auth-field">
            <span>Full name</span>
            <span class="auth-input-wrap">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M5 21a7 7 0 0 1 14 0"/></svg>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Your name" autocomplete="name" maxlength="255" required autofocus>
            </span>
        </label>
        <label class="auth-field">
            <span>Email address</span>
            <span class="auth-input-wrap">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email" maxlength="255" required>
            </span>
        </label>
        <label class="auth-field">
            <span>Password <small>At least 10 characters, including uppercase, lowercase, and a number.</small></span>
            <span class="auth-input-wrap">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3m-4 5v2"/></svg>
                <input type="password" name="password" placeholder="Create a strong password" autocomplete="new-password" minlength="10" required>
            </span>
        </label>
        <label class="auth-field">
            <span>Confirm password</span>
            <span class="auth-input-wrap">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3m-4 5v2"/></svg>
                <input type="password" name="password_confirmation" placeholder="Enter your password again" autocomplete="new-password" minlength="10" required>
            </span>
        </label>
        <button class="auth-submit" type="submit">Create account <span aria-hidden="true">→</span></button>
    </form>

    <div class="auth-switch"><span>Already have an account?</span> <a href="{{ route('login') }}">Sign in <span aria-hidden="true">→</span></a></div>
    <div class="auth-note"><span class="auth-note-icon" aria-hidden="true">i</span><span>This prototype does not verify identities or assign agency roles. Sample prices are not official data.</span></div>
@endsection
