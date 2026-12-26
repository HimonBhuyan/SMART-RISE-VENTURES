@extends('layouts.app')

@section('title', 'SRV Facility Management | Integrated Facility Management in Delhi-NCR & PAN India')
@section('meta_description', 'Smart Rise Ventures Facility Management Pvt. Ltd. (CIN U43303HR2026PTC147202) provides SLA-driven Integrated Facility Management, Housekeeping, Security, MEP Maintenance, Pantry, Front Office, Deep Cleaning, Horticulture & Manpower Solutions across Delhi-NCR & PAN India.')
@section('meta_keywords', 'Integrated Facility Management India, Facility Management Gurugram, IFM Company Delhi NCR, Corporate Housekeeping Services, Commercial Security Services, HVAC MEP Technical Maintenance, Pantry & Cafeteria Management, Front Office Reception Services, Deep Cleaning Services, Horticulture Landscaping, Compliant Manpower Solutions PAN India')

@push('structured_data')
    @php
        $homeSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => config('company.short_name'),
            'url' => route('home'),
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => route('services.index') . '?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($homeSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <section class="hero hero-home">
        <div class="container hero-grid">
            <div>
                <span class="eyebrow eyebrow-dark hero-stagger hero-stagger-1">
                    MCA Registered &middot; CIN {{ config('company.cin') }}
                </span>
                <h1 class="hero-stagger hero-stagger-2">
                    Precision <span class="hero-highlight">Integrated Facility Management</span> for High-Performance Campuses
                </h1>
                <p class="hero-lead hero-stagger hero-stagger-3">
                    Smart Rise Ventures Facility Management Private Limited unites nine specialized operational verticals—from 24/7 MEP engineering and security to hospitality-grade housekeeping, horticulture, and compliant manpower across Gurugram &amp; Delhi-NCR.
                </p>

                <div class="hero-actions hero-stagger hero-stagger-4">
                    <a class="btn btn-primary" href="{{ route('quote.create') }}">
                        Schedule a Free Site Survey
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                    <a class="btn btn-outline-light" href="{{ route('services.index') }}">
                        Explore All 9 Services
                    </a>
                </div>

                <div class="hero-metrics hero-stagger hero-stagger-5">
                    <div class="hero-metric">
                        <strong>9 Verticals</strong>
                        <span>Single-Window IFM Delivery</span>
                    </div>
                    <div class="hero-metric">
                        <strong>100%</strong>
                        <span>PF, ESIC &amp; Labour Compliance</span>
                    </div>
                    <div class="hero-metric">
                        <strong>24/7</strong>
                        <span>Site Command &amp; SLA Support</span>
                    </div>
                </div>

                <a class="hero-scroll-cue hero-stagger hero-stagger-5" href="#services-showcase">
                    <span>Scroll down to explore all 9 services</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M12 5v14M6 13l6 6 6-6"/></svg>
                </a>
            </div>

            <figure class="hero-visual hero-visual-stage hero-stagger hero-stagger-visual">
                <img
                    src="{{ asset('images/hero-atrium.jpg') }}"
                    alt="Modern commercial corporate lobby maintained by SRV Facility Management in Gurugram"
                    width="1280"
                    height="800"
                    fetchpriority="high"
                >
                <figcaption class="hero-visual-caption">
                    <span><strong>Headquarters:</strong> Bhondsi, Badshahpur, Gurugram (122102)</span>
                    <span style="color:var(--gold-400);font-weight:700;">Active &middot; ROC Haryana</span>
                </figcaption>
            </figure>
        </div>
    </section>

    <div class="trust-strip" aria-label="Corporate Trust Credentials">
        <div class="container trust-strip-grid">
            <div class="trust-item">
                <span class="trust-item-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 3l7 3v6c0 4.5-3 8.2-7 9.5-4-1.3-7-5-7-9.5V6l7-3z"/><path d="M9 12l2 2 4-4"/></svg>
                </span>
                <span>MCA Active &middot; Reg. {{ config('company.registration_number') }}</span>
            </div>
            <div class="trust-item">
                <span class="trust-item-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8l2 2 4-4"/></svg>
                </span>
                <span>100% Police-Verified Personnel</span>
            </div>
            <div class="trust-item">
                <span class="trust-item-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                </span>
                <span>Monthly EPF &amp; ESIC Audit Pack</span>
            </div>
            <div class="trust-item">
                <span class="trust-item-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>
                </span>
                <span>Rapid Deployment Across NCR</span>
            </div>
        </div>
    </div>

    <section class="section" id="services-showcase">
        <div class="container">
            <div class="section-header">
                <span class="eyebrow">Our 9 Core Service Verticals</span>
                <h2 style="margin-block-start:0.75rem;">Complete Facility Stewardship Under One Roof</h2>
                <p>
                    Eliminate multi-vendor friction with standardized SOPs, verified uniformed personnel, and measurable SLAs tailored to your property footprint.
                </p>
            </div>

            <div class="filter-bar" role="group" aria-label="Filter services by category" data-service-filter-group>
                <button type="button" class="filter-pill is-active" aria-pressed="true" data-category-filter="all">
                    All Services ({{ $services->count() }})
                </button>
                @foreach($categories as $category)
                    <button type="button" class="filter-pill" aria-pressed="false" data-category-filter="{{ $category }}">
                        {{ $category }}
                    </button>
                @endforeach
            </div>

            <p id="service-filter-status" class="visually-hidden" aria-live="polite"></p>

            <div class="grid-3" data-service-grid>
                @foreach($services as $service)
                    <article class="service-card" data-service-category="{{ $service->category }}">
                        <div class="service-card-media">
                            <img
                                src="{{ asset(ltrim($service->image_path ?: '/images/hero-atrium.jpg', '/')) }}"
                                alt="{{ $service->title }} operations by SRV Facility Management"
                                width="640"
                                height="360"
                                loading="lazy"
                            >
                            <span class="service-card-badge">0{{ $service->order_number }}</span>
                        </div>

                        <div class="service-card-body">
                            <div class="service-card-top" style="margin-block-end:0.65rem;">
                                <div class="service-category-label" style="margin-block-end:0;">{{ $service->category }}</div>
                                <span class="service-icon-box" style="inline-size:2.35rem;block-size:2.35rem;">
                                    <x-service-icon :icon="$service->icon_key" :size="19" />
                                </span>
                            </div>

                            <h3>{{ $service->title }}</h3>
                            <p>{{ $service->summary }}</p>

                            <ul class="service-highlights">
                                @foreach(array_slice($service->scope_items, 0, 3) as $item)
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <div class="service-card-footer">
                                <span class="sla-chip">{{ $service->response_time }}</span>
                                <a class="card-link" href="{{ route('services.show', $service->slug) }}">
                                    Scope &amp; SLAs
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section-muted">
        <div class="container">
            <div class="section-header">
                <span class="eyebrow">Operational Excellence in Action</span>
                <h2 style="margin-block-start:0.75rem;">Hard Engineering Precision Meets Executive Hospitality</h2>
                <p>
                    See how SRV teams maintain mission-critical plant rooms, access-controlled lobbies, executive dining lounges, and manicured campus grounds.
                </p>
            </div>

            <div class="grid-2">
                <article class="showcase-card">
                    <img
                        src="{{ asset('images/tech-maintenance.jpg') }}"
                        alt="SRV Facility Management engineer inspecting commercial HVAC and BMS mechanical equipment"
                        width="800"
                        height="500"
                        loading="lazy"
                    >
                    <div class="showcase-card-body">
                        <div class="service-category-label">Hard Services &amp; MEP Reliability</div>
                        <h3>Preventive Technical Maintenance &amp; BMS Audits</h3>
                        <p style="color:var(--text-secondary);margin-block:0.65rem 1.15rem;">
                            Certified electrical, HVAC, plumbing, and BMS specialists run structured preventive maintenance calendars, Lockout-Tagout safety checks, and energy optimization logs for 99.8% uptime.
                        </p>
                        <a class="card-link" href="{{ route('services.show', 'technical-maintenance') }}">
                            Explore Technical Maintenance
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                    </div>
                </article>

                <article class="showcase-card">
                    <img
                        src="{{ asset('images/security-concierge.jpg') }}"
                        alt="Uniformed corporate security guard and front office reception desk in an executive tower lobby"
                        width="800"
                        height="500"
                        loading="lazy"
                    >
                    <div class="showcase-card-body">
                        <div class="service-category-label">Access Control &amp; First Impressions</div>
                        <h3>Disciplined Security &amp; Front Office Concierge</h3>
                        <p style="color:var(--text-secondary);margin-block:0.65rem 1.15rem;">
                            Vetted security guards, turnstile supervision, and hospitality-trained reception executives deliver seamless visitor onboarding, gate-pass discipline, and round-the-clock vigilance.
                        </p>
                        <a class="card-link" href="{{ route('services.show', 'security-services') }}">
                            Explore Security &amp; Front Office
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                    </div>
                </article>

                <article class="showcase-card">
                    <img
                        src="{{ asset('images/pantry-cafeteria.jpg') }}"
                        alt="Modern spotless corporate pantry espresso counter and executive cafeteria dining lounge"
                        width="800"
                        height="500"
                        loading="lazy"
                    >
                    <div class="showcase-card-body">
                        <div class="service-category-label">Workplace Dining &amp; Boardroom Care</div>
                        <h3>Hygienic Pantry &amp; Cafeteria Operations</h3>
                        <p style="color:var(--text-secondary);margin-block:0.65rem 1.15rem;">
                            Trained pantry stewards maintain espresso stations, executive boardrooms, and high-traffic dining halls under FSSAI-aligned hygiene and rapid table-turnaround standards.
                        </p>
                        <a class="card-link" href="{{ route('services.show', 'pantry-cafeteria-management') }}">
                            Explore Pantry &amp; Cafeteria
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                    </div>
                </article>

                <article class="showcase-card">
                    <img
                        src="{{ asset('images/horticulture-campus.jpg') }}"
                        alt="Manicured corporate campus lawns, stone walkways, and trimmed hedges maintained by SRV"
                        width="800"
                        height="500"
                        loading="lazy"
                    >
                    <div class="showcase-card-body">
                        <div class="service-category-label">Grounds &amp; Exterior Stewardship</div>
                        <h3>Horticulture, Landscaping &amp; Deep Restoration</h3>
                        <p style="color:var(--text-secondary);margin-block:0.65rem 1.15rem;">
                            Horticulturists and restoration squads maintain manicured lawns, indoor bio-planters, drip irrigation, and periodic marble/carpet deep-cleaning cycles across commercial campuses.
                        </p>
                        <a class="card-link" href="{{ route('services.show', 'horticulture-landscaping') }}">
                            Explore Horticulture &amp; Landscaping
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-header">
                <span class="eyebrow">Seamless Mobilization</span>
                <h2 style="margin-block-start:0.75rem;">How SRV Transitions Your Facility in 4 Structured Steps</h2>
                <p>
                    Zero handover disruption—whether onboarding a brand-new commercial tower or replacing an existing multi-vendor setup.
                </p>
            </div>

            <div class="grid-4">
                <article class="process-step">
                    <span class="process-step-num">01</span>
                    <h3>On-Site Technical Audit</h3>
                    <p style="font-size:0.91rem;color:var(--text-secondary);margin-block-start:0.45rem;">
                        Complimentary walkthrough of MEP assets, footfall zones, shift timings, and security perimeter points.
                    </p>
                </article>
                <article class="process-step">
                    <span class="process-step-num">02</span>
                    <h3>Soft Service Audit</h3>
                    <p style="font-size:0.91rem;color:var(--text-secondary);margin-block-start:0.45rem;">
                        Itemized manpower, machinery, chemical kit, and statutory cost proposal aligned with your budget.
                    </p>
                </article>
                <article class="process-step">
                    <span class="process-step-num">03</span>
                    <h3>Vetted Team Deployment</h3>
                    <p style="font-size:0.91rem;color:var(--text-secondary);margin-block-start:0.45rem;">
                        Police-verified uniformed teams onboarded with site SOPs, PPE gear, and backup bench coverage.
                    </p>
                </article>
                <article class="process-step">
                    <span class="process-step-num">04</span>
                    <h3>Digital QA &amp; Monthly MIS</h3>
                    <p style="font-size:0.91rem;color:var(--text-secondary);margin-block-start:0.45rem;">
                        Daily supervisor audits, SLA scorecards, and transparent EPF/ESIC challan packs every billing cycle.
                    </p>
                </article>
            </div>
        </div>
    </section>

    <section class="section section-muted">
        <div class="container">
            <div class="section-header">
                <span class="eyebrow">Industries We Serve</span>
                <h2 style="margin-block-start:0.75rem;">Tailored Service Matrices by Property Sector</h2>
                <p>
                    Every asset class has distinct footfall, compliance, and uptime demands. We customize shift matrices and equipment kits for each sector.
                </p>
            </div>

            <div class="grid-4">
                @foreach($sectors as $sector)
                    <article class="info-card">
                        <h3 style="margin-block-end:0.6rem;">{{ $sector->name }}</h3>
                        <p style="font-size:0.91rem;color:var(--text-secondary);margin-block-end:1rem;">
                            {{ $sector->summary }}
                        </p>
                        <div style="font-size:0.8rem;font-weight:700;color:var(--royal-700);text-transform:uppercase;letter-spacing:0.04em;margin-block-end:0.4rem;">
                            Recommended Mix
                        </div>
                        <ul class="service-highlights" style="margin-block-end:0;">
                            @foreach($sector->recommended_services as $rec)
                                <li>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                                    <span>{{ $rec }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section-dark">
        <div class="container grid-2" style="align-items:center;">
            <div>
                <span class="eyebrow eyebrow-dark">Corporate Governance &amp; Leadership</span>
                <h2 style="margin-block:0.85rem 1rem;">Built on Statutory Integrity &amp; Director-Led Accountability</h2>
                <p style="color:var(--text-on-dark-muted);margin-block-end:1.5rem;">
                    Incorporated on {{ config('company.incorporation_date') }} under ROC Haryana ({{ config('company.cin') }}), {{ config('company.legal_name') }} operates with transparent payroll, EPF/ESIC filings, police-verified staffing, and direct leadership oversight.
                </p>

                <div class="grid-2" style="gap:1rem;margin-block-end:1.5rem;">
                    @foreach(config('company.directors') as $director)
                        <div class="dark-card director-card" style="padding:1.1rem;">
                            <span class="director-monogram" aria-hidden="true">
                                {{ collect(explode(' ', $director['name']))->map(fn ($p) => substr($p, 0, 1))->implode('') }}
                            </span>
                            <div>
                                <div style="font-size:0.75rem;font-weight:700;color:var(--gold-400);text-transform:uppercase;letter-spacing:0.04em;">{{ $director['designation'] }}</div>
                                <strong style="font-size:1.05rem;color:#ffffff;">{{ $director['name'] }}</strong>
                                <div style="font-size:0.83rem;color:var(--text-on-dark-muted);">DIN: {{ $director['din'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div style="display:flex;flex-wrap:wrap;gap:0.85rem;">
                    <a class="btn btn-primary" href="{{ route('quote.create') }}">Request Custom Proposal</a>
                    <a class="btn btn-outline-light" href="{{ route('about') }}">View MCA Credentials</a>
                </div>
            </div>

            <div class="grid-2" style="gap:1rem;">
                <div class="dark-card">
                    <h3 style="font-size:1.05rem;margin-block-end:0.4rem;">100% Statutory Audit Pack</h3>
                    <p style="font-size:0.9rem;">Monthly EPF, ESIC, wage register, and GST compliance documentation provided with every invoice.</p>
                </div>
                <div class="dark-card">
                    <h3 style="font-size:1.05rem;margin-block-end:0.4rem;">Police-Verified Workforce</h3>
                    <p style="font-size:0.9rem;">Complete KYC, Aadhaar verification, and background screening before site deployment.</p>
                </div>
                <div class="dark-card">
                    <h3 style="font-size:1.05rem;margin-block-end:0.4rem;">Gurugram Rapid Mobilization</h3>
                    <p style="font-size:0.9rem;">Headquartered in Bhondsi, Badshahpur for fast supervision across Sohna Road, Golf Course Ext., and Manesar.</p>
                </div>
                <div class="dark-card">
                    <h3 style="font-size:1.05rem;margin-block-end:0.4rem;">SOP &amp; SLA Scorecards</h3>
                    <p style="font-size:0.9rem;">Daily digital checklists, surprise quality audits, and monthly review decks with your facility head.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="client-reviews" class="section section-muted">
        <div class="container">
            <div class="reviews-header-row">
                <div>
                    <span class="eyebrow">Client Feedback &amp; Ratings</span>
                    <h2 style="margin-block:0.75rem 0.5rem;">Trusted by Facility Heads &amp; RWAs</h2>
                    <p style="color:var(--text-secondary);max-inline-size:56ch;">
                        Verified feedback from commercial towers, residential townships, and industrial campuses partnered with SRV Facility Management.
                    </p>
                </div>
                <div class="reviews-score-pill" aria-label="Average client rating">
                    <span class="reviews-score-stars" aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                    <div>
                        <strong>{{ number_format($averageRating, 1) }} / 5.0</strong>
                        <span>{{ $reviewCount }} {{ $reviewCount === 1 ? 'client review' : 'client reviews' }}</span>
                    </div>
                </div>
            </div>

            <div class="reviews-layout-horizontal">
                <form action="{{ route('reviews.store') }}" method="POST" class="review-form-card review-form-horizontal" aria-labelledby="leave-review-heading">
                    @csrf
                    <div style="position:absolute;left:-9999px;inline-size:1px;block-size:1px;overflow:hidden;" aria-hidden="true">
                        <label for="review-website-url">Website</label>
                        <input type="text" id="review-website-url" name="website_url" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="review-form-top-row">
                        <div>
                            <span class="eyebrow">Share Your Experience</span>
                            <h3 id="leave-review-heading" style="margin-block:0.45rem 0.15rem;">Write a Client Review</h3>
                        </div>

                        <div class="review-rating-inline">
                            <span class="star-picker-label" style="margin-block-end:0;">Your Rating *</span>
                            <div class="star-picker" role="radiogroup" aria-label="Star rating">
                                @for($star = 5; $star >= 1; $star--)
                                    <input
                                        type="radio"
                                        id="rating-{{ $star }}"
                                        name="rating"
                                        value="{{ $star }}"
                                        @checked((int) old('rating', 5) === $star)
                                    >
                                    <label for="rating-{{ $star }}" title="{{ $star }} stars">&#9733;</label>
                                @endfor
                            </div>
                        </div>
                    </div>

                    @if(session('review_status'))
                        <div class="alert-banner alert-success" role="status" style="margin-block:0.85rem;">
                            <span role="img" aria-label="Success">&#9989;</span>
                            <span>{{ session('review_status') }}</span>
                        </div>
                    @endif

                    @if($errors->review->any())
                        <div class="alert-banner alert-error" role="alert" style="margin-block:0.85rem;">
                            <span role="img" aria-label="Error">&#10060;</span>
                            <span>{{ $errors->review->first() }}</span>
                        </div>
                    @endif

                    <div class="review-form-grid-3">
                        <div class="field" style="margin-block-end:0;">
                            <label for="reviewer_name">Your Name *</label>
                            <input type="text" id="reviewer_name" name="reviewer_name" value="{{ old('reviewer_name') }}" placeholder="e.g. Rohit Sharma" required>
                        </div>

                        <div class="field" style="margin-block-end:0;">
                            <label for="company_or_role">Company / RWA / Designation</label>
                            <input type="text" id="company_or_role" name="company_or_role" value="{{ old('company_or_role') }}" placeholder="e.g. Admin Head, DLF Corporate Greens">
                        </div>

                        <div class="field" style="margin-block-end:0;">
                            <label for="service_used">Service Vertical</label>
                            <select id="service_used" name="service_used">
                                <option value="">Select a service (optional)</option>
                                @foreach($services as $svc)
                                    <option value="{{ $svc->title }}" @selected(old('service_used') === $svc->title)>{{ $svc->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="review-form-bottom-row">
                        <div class="field" style="margin-block-end:0;flex:1;">
                            <label for="review_comment">Your Review *</label>
                            <input
                                type="text"
                                id="review_comment"
                                name="comment"
                                value="{{ old('comment') }}"
                                placeholder="Share how our team performed on site..."
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-navy review-submit-btn">
                            Submit Review
                        </button>
                    </div>
                </form>

                @if($reviews->isNotEmpty())
                    <div class="reviews-cards-grid">
                        @foreach($reviews as $review)
                            <article class="review-card">
                                <div class="review-card-top">
                                    <div class="review-stars" aria-label="{{ $review->rating }} out of 5 stars">
                                        @for($i = 1; $i <= 5; $i++)
                                            <span class="{{ $i <= $review->rating ? 'is-filled' : '' }}" aria-hidden="true">&#9733;</span>
                                        @endfor
                                    </div>
                                    @if($review->service_used)
                                        <span class="review-service-tag">{{ $review->service_used }}</span>
                                    @endif
                                </div>

                                <blockquote class="review-quote">
                                    &ldquo;{{ $review->comment }}&rdquo;
                                </blockquote>

                                <div class="review-author">
                                    <span class="review-avatar" aria-hidden="true">
                                        {{ collect(explode(' ', $review->reviewer_name))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('') }}
                                    </span>
                                    <div>
                                        <strong>{{ $review->reviewer_name }}</strong>
                                        @if($review->company_or_role)
                                            <span>{{ $review->company_or_role }}</span>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-header">
                <span class="eyebrow">Procurement &amp; Operations FAQs</span>
                <h2 style="margin-block-start:0.75rem;">Common Questions from Facility Heads &amp; RWAs</h2>
            </div>

            <div class="faq-list" style="margin-block-end:3.5rem;">
                <div class="faq-item">
                    <h3>
                        <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-1">
                            <span>Can we bundle all 9 services or engage SRV for just 1–2 verticals?</span>
                            <svg class="faq-chevron" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                        </button>
                    </h3>
                    <div id="faq-panel-1" class="faq-panel" hidden>
                        Both options are supported. Many corporate towers and townships choose our Integrated Facility Management (IFM) model for single-window SLA governance, while industrial warehouses or clinics often engage us specifically for Technical Maintenance, Security, Deep Cleaning, or Manpower Solutions.
                    </div>
                </div>

                <div class="faq-item">
                    <h3>
                        <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-2">
                            <span>What statutory compliance documents are submitted with monthly billing?</span>
                            <svg class="faq-chevron" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                        </button>
                    </h3>
                    <div id="faq-panel-2" class="faq-panel" hidden>
                        Every monthly invoice pack includes verified attendance summaries, wage bank-transfer proof, EPF ECR &amp; challan receipts, ESIC contribution filings, GST compliance, and updated police-verification dossiers for all deployed personnel.
                    </div>
                </div>

                <div class="faq-item">
                    <h3>
                        <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-3">
                            <span>How fast can SRV mobilize staff in Gurugram, Manesar, and Delhi-NCR?</span>
                            <svg class="faq-chevron" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                        </button>
                    </h3>
                    <div id="faq-panel-3" class="faq-panel" hidden>
                        One-time Deep Cleaning squads mobilize within 48 hours. Ongoing Manpower, Housekeeping, and Security shifts typically mobilize within 72 hours to 15 days depending on headcount and background-verification clearances.
                    </div>
                </div>

                <div class="faq-item">
                    <h3>
                        <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-4">
                            <span>Do you schedule Deep Cleaning and Horticulture without disrupting office hours?</span>
                            <svg class="faq-chevron" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                        </button>
                    </h3>
                    <div id="faq-panel-4" class="faq-panel" hidden>
                        Yes. Carpet shampooing, Italian marble crystallization, facade washing, and tank disinfection are scheduled during night windows or weekends, while routine horticulture pruning and lawn mowing follow quiet early-morning rosters.
                    </div>
                </div>
            </div>

            <div class="cta-banner">
                <div>
                    <span class="eyebrow eyebrow-dark">Ready for Zero-Hassle Facility Operations?</span>
                    <h2 style="margin-block-start:0.75rem;">Book a Complimentary Site Walkthrough in Gurugram &amp; Delhi-NCR</h2>
                    <p>
                        Receive a customized manpower, machinery, and SLA proposal covering any combination of our nine service verticals within 48 hours of inspection.
                    </p>
                </div>
                <div style="display:flex;flex-wrap:wrap;gap:0.85rem;">
                    <a class="btn btn-primary" href="{{ route('quote.create') }}">Schedule Site Survey</a>
                    <a class="btn btn-outline-light" href="mailto:{{ config('company.email') }}">Email RFP Directly</a>
                </div>
            </div>
        </div>
    </section>
@endsection
