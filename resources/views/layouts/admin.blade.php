<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Operations Command | ' . config('company.short_name'))</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('favicon-48x48.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon-192x192.png') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" sizes="192x192" href="{{ asset('favicon-192x192.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body">
    <div class="admin-shell">
        <div class="admin-sidebar-backdrop" data-admin-sidebar-backdrop hidden></div>

        <aside class="admin-sidebar" id="admin-sidebar" aria-label="Operations Admin Navigation">
            <div class="admin-sidebar-brand">
                <a href="{{ route('admin.dashboard') }}" class="admin-brand-link">
                    <img src="{{ asset('images/srv-logo.png') }}" alt="SRV logo" width="44" height="44" class="admin-brand-logo">
                    <div>
                        <div class="admin-brand-title">SRV COMMAND</div>
                        <div class="admin-brand-sub">Operations Portal</div>
                    </div>
                </a>
                <button type="button" class="admin-sidebar-close" data-admin-sidebar-close aria-label="Close navigation">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="admin-sidebar-meta">
                <span class="admin-cin-pill">{{ config('company.cin') }}</span>
            </div>

            <nav class="admin-nav">
                <div class="admin-nav-group-label">Command</div>
                <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.inquiries.index') }}" class="admin-nav-link {{ request()->routeIs('admin.inquiries.*') ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M16 13H8M16 17H8M10 9H8"/></svg>
                    <span>Inquiries &amp; RFPs</span>
                    @if(($adminCounts['new_inquiries'] ?? 0) > 0)
                        <span class="admin-nav-badge is-alert" title="New inquiries">{{ $adminCounts['new_inquiries'] }}</span>
                    @else
                        <span class="admin-nav-badge">{{ $adminCounts['total_inquiries'] ?? 0 }}</span>
                    @endif
                </a>

                <div class="admin-nav-group-label">Catalog &amp; Content</div>
                <a href="{{ route('admin.services.index') }}" class="admin-nav-link {{ request()->routeIs('admin.services.*') ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                    <span>Services</span>
                    <span class="admin-nav-badge">{{ $adminCounts['services'] ?? 0 }}</span>
                </a>
                <a href="{{ route('admin.sectors.index') }}" class="admin-nav-link {{ request()->routeIs('admin.sectors.*') ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/><path d="M9 9v.01M9 12v.01M9 15v.01M9 18v.01"/></svg>
                    <span>Industry Sectors</span>
                    <span class="admin-nav-badge">{{ $adminCounts['sectors'] ?? 0 }}</span>
                </a>
                <a href="{{ route('admin.reviews.index') }}" class="admin-nav-link {{ request()->routeIs('admin.reviews.*') ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    <span>Client Reviews</span>
                    @if(($adminCounts['pending_reviews'] ?? 0) > 0)
                        <span class="admin-nav-badge is-alert" title="Pending approval">{{ $adminCounts['pending_reviews'] }}</span>
                    @else
                        <span class="admin-nav-badge">{{ $adminCounts['reviews'] ?? 0 }}</span>
                    @endif
                </a>

                <div class="admin-nav-group-label">Organization</div>
                <a href="{{ route('admin.settings') }}" class="admin-nav-link {{ request()->routeIs('admin.settings') ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                    <span>Settings &amp; Governance</span>
                </a>
            </nav>

            <div class="admin-sidebar-footer">
                <a href="{{ route('home') }}" class="admin-nav-link" target="_blank" rel="noopener">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><path d="M15 3h6v6"/><path d="M10 14L21 3"/></svg>
                    <span>View Public Website</span>
                </a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="admin-nav-link admin-logout-btn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/></svg>
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="admin-main-wrap">
            <header class="admin-topbar">
                <div class="admin-topbar-left">
                    <button type="button" class="admin-mobile-toggle" data-admin-sidebar-toggle aria-label="Open navigation">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <div>
                        <h1 class="admin-page-title">@yield('page_title', 'Operations Command')</h1>
                        @hasSection('page_subtitle')
                            <p class="admin-page-subtitle">@yield('page_subtitle')</p>
                        @endif
                    </div>
                </div>

                <div class="admin-topbar-right">
                    <form action="{{ route('admin.inquiries.index') }}" method="GET" class="admin-quick-search">
                        <label for="admin-global-search" class="visually-hidden">Quick search inquiries</label>
                        <input
                            type="search"
                            id="admin-global-search"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Quick search RFPs..."
                        >
                    </form>
                    <a href="{{ route('admin.inquiries.create') }}" class="btn btn-navy admin-topbar-btn">+ Log Inquiry</a>
                </div>
            </header>

            <main class="admin-content">
                @if(session('status'))
                    <div class="alert-banner alert-success" role="status">
                        <span role="img" aria-label="Success">&#9989;</span>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert-banner alert-error" role="alert">
                        <span role="img" aria-label="Error">&#10060;</span>
                        <div>
                            <strong>Please review the following errors:</strong>
                            <ul style="margin:0.35rem 0 0;padding-inline-start:1.25rem;">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>

