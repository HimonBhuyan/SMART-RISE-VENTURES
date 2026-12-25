@extends('layouts.app')

@section('title', $service->title . ' in Delhi-NCR & PAN India | ' . config('company.short_name'))
@section('meta_description', $service->summary)
@section('meta_keywords', $service->title . ', ' . $service->category . ', ' . implode(', ', $service->sectors ?? []) . ', Facility Management Gurugram, Delhi-NCR, PAN India, Smart Rise Ventures')
@if($service->image_path)
    @section('og_image', asset($service->image_path))
@endif

@push('structured_data')
    @php
        $serviceSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $service->title,
            'serviceType' => $service->category,
            'description' => $service->summary,
            'provider' => [
                '@type' => 'Organization',
                'name' => config('company.legal_name'),
                'url' => route('home'),
            ],
            'areaServed' => ['Gurugram', 'Delhi-NCR', 'India'],
            'url' => route('services.show', $service->slug),
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($serviceSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <section class="hero" style="padding-block:clamp(2.25rem, 4.5vw, 3.75rem);">
        <div class="container">
            <nav aria-label="Breadcrumb" style="margin-block-end:1rem;font-size:0.88rem;">
                <a href="{{ route('home') }}" style="color:var(--text-on-dark-muted);">Home</a>
                <span aria-hidden="true" style="margin-inline:0.4rem;">/</span>
                <a href="{{ route('services.index') }}" style="color:var(--text-on-dark-muted);">Services</a>
                <span aria-hidden="true" style="margin-inline:0.4rem;">/</span>
                <span style="color:var(--gold-400);font-weight:600;">{{ $service->title }}</span>
            </nav>

            <div class="hero-grid" style="align-items:center;">
                <div>
                    <span class="eyebrow eyebrow-dark">
                        Service 0{{ $service->order_number }} &middot; {{ $service->category }}
                    </span>
                    <h1 style="margin-block:0.85rem 0.9rem;">{{ $service->title }}</h1>
                    <p class="hero-lead">{{ $service->tagline }}</p>
                    <div class="hero-actions" style="margin-block-end:0;">
                        <a class="btn btn-primary" href="{{ route('quote.create', ['service' => $service->slug]) }}">
                            Request Proposal for This Service
                        </a>
                        <a class="btn btn-outline-light" href="{{ route('services.index') }}">
                            View All 9 Services
                        </a>
                    </div>
                </div>

                @if($service->image_path)
                    <figure class="hero-visual">
                        <img
                            src="{{ asset(ltrim($service->image_path, '/')) }}"
                            alt="{{ $service->title }} operations by SRV Facility Management"
                            width="960"
                            height="640"
                        >
                        <figcaption class="hero-visual-caption">
                            <span><strong>SLA Coverage:</strong> {{ $service->response_time }}</span>
                            <span style="color:var(--gold-400);font-weight:700;">SOP &amp; Audit Backed</span>
                        </figcaption>
                    </figure>
                @endif
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container grid-2" style="align-items:start;">
            <div>
                <span class="eyebrow">Operational Overview</span>
                <h2 style="margin-block:0.75rem 1rem;">How We Deliver {{ $service->title }}</h2>
                <p style="color:var(--text-secondary);font-size:1.03rem;margin-block-end:1.5rem;">
                    {{ $service->description }}
                </p>

                <h3 style="margin-block-end:0.9rem;">Standard Scope of Deliverables</h3>
                <ul class="service-highlights" style="gap:0.75rem;">
                    @foreach($service->scope_items as $item)
                        <li class="info-card" style="padding:0.9rem 1.05rem;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                            <span style="font-weight:600;">{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <aside style="display:grid;gap:1.5rem;">
                <div class="info-card" style="border-inline-start:4px solid var(--gold-500);">
                    <h3 style="margin-block-end:0.85rem;">Measurable SLA Benchmarks</h3>
                    <ul class="service-highlights" style="margin-block-end:0;gap:0.65rem;">
                        @foreach($service->sla_highlights as $sla)
                            <li>
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M12 3l7 3v6c0 4.5-3 8.2-7 9.5-4-1.3-7-5-7-9.5V6l7-3z"/><path d="M9 12l2 2 4-4"/></svg>
                                <span>{{ $sla }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="info-card">
                    <h3 style="margin-block-end:0.85rem;">Ideal Property Sectors</h3>
                    <div style="display:flex;flex-wrap:wrap;gap:0.5rem;">
                        @foreach($service->sectors as $sector)
                            <span class="eyebrow" style="text-transform:none;letter-spacing:0;">{{ $sector }}</span>
                        @endforeach
                    </div>
                </div>

                <div class="cta-dark-card">
                    <h3 style="margin-block-end:0.55rem;">Need a Site-Specific BOQ?</h3>
                    <p style="font-size:0.93rem;margin-block-end:1.15rem;">
                        Our operations team conducts complimentary on-site inspections across Gurugram and Delhi-NCR to size headcount, shifts, and equipment accurately.
                    </p>
                    <a class="btn btn-primary" style="inline-size:100%;" href="{{ route('quote.create', ['service' => $service->slug]) }}">
                        Request Quote for {{ $service->title }}
                    </a>
                </div>
            </aside>
        </div>
    </section>

    <section class="section section-muted">
        <div class="container">
            <div class="section-header">
                <h2>Explore Complementary Services</h2>
                <p>Bundle multiple verticals under Integrated Facility Management for unified supervision and cost efficiency.</p>
            </div>

            <div class="grid-3">
                @foreach($relatedServices as $related)
                    <article class="service-card">
                        <div class="service-card-media">
                            <img
                                src="{{ asset(ltrim($related->image_path ?: '/images/hero-atrium.jpg', '/')) }}"
                                alt="{{ $related->title }} operations by SRV Facility Management"
                                width="640"
                                height="360"
                                loading="lazy"
                            >
                            <span class="service-card-badge">0{{ $related->order_number }}</span>
                        </div>
                        <div class="service-card-body">
                            <div class="service-card-top" style="margin-block-end:0.65rem;">
                                <div class="service-category-label" style="margin-block-end:0;">{{ $related->category }}</div>
                                <span class="service-icon-box" style="inline-size:2.35rem;block-size:2.35rem;">
                                    <x-service-icon :icon="$related->icon_key" :size="19" />
                                </span>
                            </div>
                            <h3>{{ $related->title }}</h3>
                            <p>{{ $related->summary }}</p>
                            <div class="service-card-footer">
                                <a class="card-link" href="{{ route('services.show', $related->slug) }}">
                                    View Details
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
