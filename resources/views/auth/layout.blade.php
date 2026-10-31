<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#153a2d">
    <title>@yield('title') · AgriWatch</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-page">
    <main class="auth-shell">
        <section class="auth-brand-panel">
            <a class="brand auth-brand" href="{{ route('login') }}" aria-label="AgriWatch home">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 40 40" fill="none">
                        <path d="M20 5c7.8 5.3 12 11 12 18a12 12 0 0 1-24 0C8 16 12.2 10.3 20 5Z" fill="currentColor" opacity=".18"/>
                        <path d="M26.9 12.7c-8.8.4-14 4.8-14 11.6a7 7 0 0 0 13.5 2.4c1.4-3.1.3-7.4-4.1-9.9M14 30.5c2.4-4.4 5.1-7.3 9-9.6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                    </svg>
                </span>
                <span class="brand-copy">
                    <strong>AgriWatch</strong>
                    <small>DA PRICE MONITORING</small>
                </span>
            </a>

            <div class="auth-brand-content">
                <span class="auth-label"><span></span> DEPARTMENT OF AGRICULTURE · PROTOTYPE</span>
                <h1>Better market<br>insight starts<br>at the <span>source.</span></h1>
                <p>A shared view of agricultural prices to support informed decisions, from the farmgate to the marketplace.</p>
                <div class="auth-illustration" aria-hidden="true">
                    <div class="auth-illustration-sun"></div>
                    <div class="auth-illustration-field field-one"></div>
                    <div class="auth-illustration-field field-two"></div>
                    <div class="auth-illustration-field field-three"></div>
                    <div class="auth-illustration-stem stem-one"><i></i><b></b></div>
                    <div class="auth-illustration-stem stem-two"><i></i><b></b></div>
                    <div class="auth-illustration-stem stem-three"><i></i><b></b></div>
                    <div class="auth-illustration-stem stem-four"><i></i><b></b></div>
                </div>
            </div>

            <div class="auth-brand-footer"><span>AGRIWATCH</span><span>BETTER DATA, BETTER DECISIONS.</span></div>
        </section>

        <section class="auth-form-panel">
            <div class="auth-form-top"><span>DA PRICE MONITORING</span><span class="auth-status-dot"></span><span>Secure workspace</span></div>
            <div class="auth-form-wrap">
                @yield('content')
            </div>
            <footer class="auth-form-footer">
                <span>For demonstration purposes only.</span>
                <span>Not an official DA publication.</span>
            </footer>
        </section>
    </main>
</body>
</html>
