<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#122b24">
    <title>@yield('title', 'Dashboard') · AgriWatch</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar" id="app-sidebar">
            <a class="brand" href="{{ route('dashboard') }}" aria-label="AgriWatch home">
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

            <div class="sidebar-label">WORKSPACE</div>
            <nav class="side-nav" aria-label="Main navigation">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="8" height="8" rx="1.5"/><rect x="13" y="3" width="8" height="5" rx="1.5"/><rect x="13" y="10" width="8" height="11" rx="1.5"/><rect x="3" y="13" width="8" height="8" rx="1.5"/></svg>
                    <span>Overview</span>
                </a>
                <a class="nav-link {{ request()->routeIs('prices.index') ? 'is-active' : '' }}" href="{{ route('prices.index') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5.5h16M4 12h16M4 18.5h16"/><circle cx="8" cy="5.5" r="2"/><circle cx="15" cy="12" r="2"/><circle cx="10" cy="18.5" r="2"/></svg>
                    <span>Commodity prices</span>
                </a>
                <a class="nav-link" href="{{ route('dashboard') }}#regions">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3V6Z"/><path d="M9 3v15m6-12v15"/></svg>
                    <span>Regional overview</span>
                </a>
                <a class="nav-link" href="{{ route('reports.export') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V10Z"/><path d="M13 3v7h7M8 14h8m-8 4h8"/></svg>
                    <span>Reports &amp; export</span>
                </a>
            </nav>

            <div class="sidebar-label sidebar-label-spaced">FIELD OPERATIONS</div>
            <nav class="side-nav" aria-label="Field operations">
                <a class="nav-link {{ request()->routeIs('prices.create') ? 'is-active' : '' }}" href="{{ route('prices.create') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/><circle cx="12" cy="12" r="9"/></svg>
                    <span>Capture a price</span>
                    <span class="nav-pill">FIELD</span>
                </a>
            </nav>

            <div class="sidebar-foot">
                <div class="connectivity"><span class="online-dot"></span><span>Monitoring workspace</span></div>
                <p>Illustrative prototype<br>For demonstration only</p>
            </div>
        </aside>

        <div class="main-column">
            <header class="topbar">
                <button class="menu-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false" aria-controls="app-sidebar" data-menu-toggle>
                    <span></span><span></span><span></span>
                </button>
                <div class="breadcrumb"><span>DA PRICE MONITORING</span><span class="breadcrumb-divider">/</span><strong>@yield('section', 'Overview')</strong></div>
                <div class="topbar-actions">
                    <a class="topbar-region" href="{{ route('dashboard') }}#regions"><span class="globe-icon">◎</span> National view <span class="chevron">⌄</span></a>
                    <span class="topbar-separator"></span>
                    <div class="user-chip">
                        <span class="user-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="user-name">{{ auth()->user()->name }}</span>
                        <form class="logout-form" method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="logout-button" type="submit">Sign out</button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="page-content">
                @yield('content')
            </main>
        </div>
    </div>
    <div class="mobile-backdrop" data-menu-backdrop></div>
</body>
</html>
