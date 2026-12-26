<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('company.short_name') . ' | Integrated Facility Management in Delhi-NCR & PAN India')</title>
    <meta name="description" content="@yield('meta_description', config('company.legal_name') . ' delivers Integrated Facility Management, Housekeeping, Security, Technical Maintenance, Pantry, Front Office, Deep Cleaning, Horticulture & Manpower Solutions across Gurugram, Delhi-NCR & PAN India.')">
    <meta name="keywords" content="@yield('meta_keywords', 'Integrated Facility Management, Facility Management Company India, Facility Management Gurugram, IFM Services Delhi NCR, Housekeeping Services, Security Guard Services, Technical Maintenance HVAC MEP, Pantry & Cafeteria Management, Front Office Management, Deep Cleaning Services, Horticulture & Landscaping, Manpower Outsourcing PAN India, Smart Rise Ventures Facility Management')">
    <meta name="robots" content="@yield('robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1')">
    <meta name="author" content="{{ config('company.legal_name') }}">
    <meta name="theme-color" content="#071326">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('favicon-48x48.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon-192x192.png') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" sizes="192x192" href="{{ asset('favicon-192x192.png') }}">

    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:locale" content="en_IN">
    <meta property="og:site_name" content="{{ config('company.short_name') }}">
    <meta property="og:title" content="@yield('title', config('company.short_name') . ' | Integrated Facility Management')">
    <meta property="og:description" content="@yield('meta_description', config('company.legal_name') . ' delivers Integrated Facility Management, Housekeeping, Security, Technical Maintenance, Pantry, Front Office, Deep Cleaning, Horticulture & Manpower Solutions across Gurugram, Delhi-NCR & PAN India.')">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="@yield('og_image', asset('images/hero-atrium.jpg'))">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', config('company.short_name') . ' | Integrated Facility Management')">
    <meta name="twitter:description" content="@yield('meta_description', config('company.legal_name') . ' delivers Integrated Facility Management across Gurugram, Delhi-NCR & PAN India.')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/hero-atrium.jpg'))">

    @php
        $orgSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'ProfessionalService',
            'name' => config('company.short_name'),
            'legalName' => config('company.legal_name'),
            'url' => url('/'),
            'logo' => asset('images/srv-logo.png'),
            'image' => asset('images/hero-atrium.jpg'),
            'email' => config('company.email'),
            'telephone' => config('company.phone_href'),
            'areaServed' => ['Gurugram', 'Delhi-NCR', 'India'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Ryan Enclave, Bhondsi, Badshahpur',
                'addressLocality' => 'Gurugram',
                'addressRegion' => 'Haryana',
                'postalCode' => '122102',
                'addressCountry' => 'IN',
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @stack('structured_data')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="expect" href="#main-content" blocking="render">
    @if(request()->routeIs('home'))
        <noscript><style>.landing-loader{display:none !important;}</style></noscript>
        <script>
            (function () {
                try {
                    var nav = performance.getEntriesByType && performance.getEntriesByType('navigation')[0];
                    var navType = nav ? nav.type : 'navigate';
                    var seen = sessionStorage.getItem('srv_landing_seen') === '1';
                    if (navType === 'back_forward' || (seen && navType !== 'reload')) {
                        document.documentElement.dataset.srvSkipLoader = '1';
                    }
                } catch (e) {}
            })();
        </script>
    @endif
</head>
<body>
    @if(request()->routeIs('home'))
        <div id="landing-loader" class="landing-loader" role="status" aria-live="polite" aria-label="Loading Smart Rise Ventures">
            <div class="landing-loader-card">
                <div class="landing-loader-logo-wrap">
                    <img src="{{ asset('images/srv-logo.png') }}" alt="Smart Rise Ventures logo" width="160" height="68" decoding="sync" fetchpriority="high">
                </div>
                <p class="landing-loader-brand">SMART RISE VENTURES</p>
                <p class="landing-loader-sub">Facility Management Pvt. Ltd.</p>
                <progress class="loading-spinner" aria-label="Loading application"></progress>
            </div>
        </div>
    @endif

    <div id="page-loader" class="page-loader" hidden aria-hidden="true">
        <div class="page-loader-bar"></div>
        <div class="page-loader-pill">
            <progress class="loading-spinner loading-spinner-sm" aria-label="Loading next page"></progress>
            <span>Loading&hellip;</span>
        </div>
    </div>

    <a href="#main-content" class="skip-link visually-hidden">Skip to main content</a>

    <div class="utility-bar">
        <div class="container utility-bar-inner">
            <div class="utility-items">
                <span class="cin-tag">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 3l7 3v6c0 4.5-3 8.2-7 9.5-4-1.3-7-5-7-9.5V6l7-3z"/><path d="M9 12l2 2 4-4"/></svg>
                    CIN: {{ config('company.cin') }}
                </span>
                <span>Gurugram &amp; Delhi-NCR Operations</span>
            </div>
            <div class="utility-items">
                <a href="mailto:{{ config('company.email') }}">{{ config('company.email') }}</a>
                <a href="{{ route('admin.inquiries.index') }}">Operations Portal</a>
            </div>
        </div>
    </div>

    <header class="site-header">
        <div class="container header-inner">
            <a class="site-logo" href="{{ route('home') }}">
                <img src="{{ asset('images/srv-logo.png') }}" alt="SRV Facility Management logo" width="142" height="60">
                <span class="site-logo-meta">
                    <span class="site-logo-title">SMART RISE VENTURES</span>
                    <span class="site-logo-sub">Facility Management Pvt. Ltd.</span>
                </span>
            </a>

            <nav class="site-nav" aria-label="Primary">
                <button
                    class="menu-button"
                    type="button"
                    popovertarget="site-menu"
                    popovertargetaction="toggle"
                    aria-controls="site-menu"
                >
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <span>Menu</span>
                </button>

                <ul id="site-menu" class="site-menu" popover="auto">
                    <li>
                        <a
                            class="nav-link"
                            href="{{ route('home') }}"
                            @if(request()->routeIs('home')) aria-current="page" @endif
                        >Home</a>
                    </li>
                    <li class="nav-dropdown">
                        <button
                            class="dropdown-trigger"
                            type="button"
                            aria-expanded="false"
                            aria-controls="services-menu"
                            popovertarget="services-menu"
                        >
                            <span>Services (9)</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                        </button>
                        <ul id="services-menu" class="dropdown-list">
                            <li>
                                <a href="{{ route('services.index') }}" @if(request()->routeIs('services.index')) aria-current="page" @endif>
                                    <span class="dropdown-num">All</span>
                                    <span>All 9 Services Directory</span>
                                </a>
                            </li>
                            @foreach($navServices as $navService)
                                <li>
                                    <a
                                        href="{{ route('services.show', $navService->slug) }}"
                                        @if(request()->is('services/' . $navService->slug)) aria-current="page" @endif
                                    >
                                        <span class="dropdown-num">{{ str_pad((string) $navService->order_number, 2, '0', STR_PAD_LEFT) }}</span>
                                        <span>{{ $navService->title }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                    <li>
                        <a
                            class="nav-link"
                            href="{{ route('about') }}"
                            @if(request()->routeIs('about')) aria-current="page" @endif
                        >Company &amp; Governance</a>
                    </li>
                    <li>
                        <a
                            class="nav-link"
                            href="{{ route('contact.create') }}"
                            @if(request()->routeIs('contact.*')) aria-current="page" @endif
                        >Contact</a>
                    </li>
                    <li>
                        <a
                            class="nav-cta-link"
                            href="{{ route('quote.create') }}"
                            @if(request()->routeIs('quote.*')) aria-current="page" @endif
                        >
                            Request Site Survey
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
        <div class="scroll-progress" aria-hidden="true"></div>
    </header>

    <main id="main-content">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <img src="{{ asset('images/srv-logo.png') }}" alt="SRV Facility Management logo" width="150" height="63" style="background:#ffffff;padding:0.4rem 0.6rem;border-radius:0.5rem;margin-block-end:1rem;">
                    <h2>{{ config('company.legal_name') }}</h2>
                    <p style="font-size:0.9rem;margin-block-end:0.85rem;">
                        Registered under the Ministry of Corporate Affairs (ROC Haryana). Delivering compliant, SLA-driven facility management across commercial, residential, industrial, and institutional campuses.
                    </p>
                    <p style="font-size:0.85rem;color:var(--gold-400);font-weight:600;">
                        CIN: {{ config('company.cin') }} &middot; Reg. No. {{ config('company.registration_number') }}
                    </p>
                </div>

                <div>
                    <h3>Core Services</h3>
                    <ul class="footer-links">
                        @foreach($navServices->take(5) as $footerService)
                            <li><a href="{{ route('services.show', $footerService->slug) }}">{{ $footerService->title }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h3>Specialized Operations</h3>
                    <ul class="footer-links">
                        @foreach($navServices->slice(5) as $footerService)
                            <li><a href="{{ route('services.show', $footerService->slug) }}">{{ $footerService->title }}</a></li>
                        @endforeach
                        <li><a href="{{ route('services.index') }}">View Complete Service Matrix</a></li>
                    </ul>
                </div>

                <div>
                    <h3>Registered Office</h3>
                    <ul class="footer-links">
                        <li>{{ config('company.address') }}</li>
                        <li><strong>Email:</strong> <a href="mailto:{{ config('company.email') }}">{{ config('company.email') }}</a></li>
                        @foreach(config('company.directors') as $director)
                            <li><strong>{{ $director['name'] }}:</strong> <a href="tel:{{ $director['phone_href'] }}">{{ $director['phone'] }}</a></li>
                        @endforeach
                        <li><strong>Incorporated:</strong> {{ config('company.incorporation_date') }}</li>
                        <li><a href="{{ route('about') }}">Corporate &amp; MCA Credentials</a></li>
                        <li><a href="{{ route('quote.create') }}">Request Proposal / Site Visit</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} {{ config('company.legal_name') }}. All rights reserved.</span>
                <span>Directors: Mrs. Preeti Bhuker (DIN 08761724) &amp; Mr. Sunil Gahlot (DIN 11796179)</span>
            </div>
        </div>
    </footer>
</body>
</html>
