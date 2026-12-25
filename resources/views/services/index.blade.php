@extends('layouts.app')

@section('title', 'All 9 Facility Management Services | ' . config('company.short_name'))
@section('meta_description', 'Explore all 9 facility management divisions from Smart Rise Ventures: Integrated Facility Management, Housekeeping, Security, Technical Maintenance, Pantry, Front Office, Deep Cleaning, Horticulture & Manpower Solutions.')
@section('meta_keywords', 'Facility Management Services India, IFM Divisions, Hard Services MEP HVAC, Soft Services Housekeeping, Security & Access Control, Industrial Manpower Solutions, Commercial Deep Cleaning, Delhi NCR PAN India')

@section('content')
    <section class="hero" style="padding-block:clamp(2.25rem, 4vw, 3.5rem);">
        <div class="container">
            <span class="eyebrow eyebrow-dark">Service Directory ({{ $totalCount }} Verticals)</span>
            <h1 style="margin-block:0.85rem 0.75rem;">Complete Facility Management Services</h1>
            <p class="hero-lead">
                Browse our nine specialized service divisions. Filter by operational category or search deliverables to find the exact scope your facility requires.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <search>
                <form action="{{ route('services.index') }}" method="GET" class="info-card" style="margin-block-end:2rem;">
                    <div class="catalogue-filter-row">
                        <div class="field" style="margin-block-end:0;">
                            <label for="service-search">Search services or deliverables</label>
                            <input
                                type="search"
                                id="service-search"
                                name="q"
                                value="{{ $searchQuery }}"
                                placeholder="e.g., HVAC, deep cleaning, security, pantry, PF/ESIC"
                                autocorrect="off"
                                autocapitalize="none"
                                spellcheck="false"
                            >
                        </div>
                        <div class="field" style="margin-block-end:0;">
                            <label for="service-category">Operational category</label>
                            <select id="service-category" name="category">
                                <option value="">All Categories ({{ $totalCount }})</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category }}" @selected($selectedCategory === $category)>{{ $category }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="catalogue-filter-actions">
                            <button type="submit" class="btn btn-navy">Filter Services</button>
                            @if($searchQuery !== '' || $selectedCategory !== '')
                                <a href="{{ route('services.index') }}" class="btn btn-outline-dark">Reset</a>
                            @endif
                        </div>
                    </div>
                </form>
            </search>

            @if($services->isEmpty())
                <div class="info-card" style="text-align:center;padding:3rem 1.5rem;">
                    <h2>No matching services found</h2>
                    <p style="color:var(--text-secondary);margin-block:0.65rem 1.25rem;">
                        Try clearing your search filter or contact our team directly for custom facility scopes.
                    </p>
                    <a href="{{ route('services.index') }}" class="btn btn-navy">Show All 9 Services</a>
                </div>
            @else
                <p style="margin-block-end:1.5rem;color:var(--text-secondary);font-weight:600;">
                    Showing {{ $services->count() }} of {{ $totalCount }} core facility services
                </p>

                <div class="grid-3">
                    @foreach($services as $service)
                        <article class="service-card">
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

                                <h2>{{ $service->title }}</h2>
                                <p>{{ $service->summary }}</p>

                                <ul class="service-highlights">
                                    @foreach(array_slice($service->scope_items, 0, 4) as $item)
                                        <li>
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                                            <span>{{ $item }}</span>
                                        </li>
                                    @endforeach
                                </ul>

                                <div class="service-card-footer">
                                    <a class="card-link" href="{{ route('services.show', $service->slug) }}">
                                        Full Scope
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                    </a>
                                    <a class="btn btn-primary" style="min-block-size:40px;padding:0.45rem 0.9rem;font-size:0.84rem;" href="{{ route('quote.create', ['service' => $service->slug]) }}">
                                        Get Quote
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
