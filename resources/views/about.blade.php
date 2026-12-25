@extends('layouts.app')

@section('title', 'Company & MCA Governance | ' . config('company.short_name'))
@section('meta_description', 'Learn about Smart Rise Ventures Facility Management Pvt. Ltd. (CIN U43303HR2026PTC147202, ROC Haryana), our Promoter Directors, EPF/ESIC statutory compliance, and PAN India operations.')
@section('meta_keywords', 'Smart Rise Ventures Facility Management Pvt Ltd, U43303HR2026PTC147202, ROC Haryana Facility Management, Statutory Compliant IFM India, PF ESIC Compliant Facility Partner, Gurugram Facility Management Company')

@section('content')
    <section class="hero" style="padding-block:clamp(2.5rem, 4.5vw, 3.75rem);">
        <div class="container">
            <span class="eyebrow eyebrow-dark">Corporate Governance &amp; Leadership</span>
            <h1 style="margin-block:0.85rem 0.75rem;max-inline-size:24ch;">{{ config('company.legal_name') }}</h1>
            <p class="hero-lead">
                Incorporated under the Ministry of Corporate Affairs ({{ config('company.roc_name') }}) and headquartered in Gurugram, SRV Facility Management delivers disciplined, audit-ready operations across {{ $serviceCount }} specialized service verticals.
            </p>

            <div class="about-hero-metrics">
                <div class="about-hero-metric">
                    <span class="about-hero-metric-label">Corporate ID (CIN)</span>
                    <strong>{{ config('company.cin') }}</strong>
                </div>
                <div class="about-hero-metric">
                    <span class="about-hero-metric-label">Registrar</span>
                    <strong>{{ config('company.roc_name') }}</strong>
                </div>
                <div class="about-hero-metric">
                    <span class="about-hero-metric-label">Service Verticals</span>
                    <strong>{{ $serviceCount }} Core Divisions</strong>
                </div>
                <div class="about-hero-metric">
                    <span class="about-hero-metric-label">Operational Reach</span>
                    <strong>{{ config('company.service_region') }}</strong>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container about-main-grid">
            <div>
                <span class="eyebrow">Who We Are</span>
                <h2 style="margin-block:0.75rem 1rem;">Built for Statutory Transparency &amp; Operational Continuity</h2>
                <p style="color:var(--text-secondary);margin-block-end:1rem;">
                    Modern commercial, industrial, and residential assets demand more than ad-hoc labor contractors. {{ config('company.legal_name') }} was established to provide enterprises with a single, legally compliant, SLA-driven partner capable of managing both soft hospitality and technical engineering.
                </p>
                <p style="color:var(--text-secondary);margin-block-end:1.75rem;">
                    Operating from Bhondsi, Badshahpur in Gurugram, our field supervisors conduct scheduled quality walks, oversee statutory PF/ESIC compliance, and coordinate rapid-response maintenance teams across Delhi-NCR and PAN India.
                </p>

                <h3 style="margin-block-end:0.9rem;">Promoter Directors</h3>
                <div class="about-directors-grid">
                    @foreach(config('company.directors') as $director)
                        <article class="about-director-card">
                            <div class="about-director-top">
                                <span class="director-monogram" aria-hidden="true">
                                    {{ collect(explode(' ', $director['name']))->map(fn ($p) => substr($p, 0, 1))->implode('') }}
                                </span>
                                <div>
                                    <div class="service-category-label">{{ $director['designation'] }}</div>
                                    <h4>{{ $director['name'] }}</h4>
                                </div>
                            </div>
                            <div class="about-director-meta">
                                <a href="tel:{{ $director['phone_href'] }}" class="about-director-phone">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                    <span>{{ $director['phone'] }}</span>
                                </a>
                                <span class="about-din-badge">DIN: {{ $director['din'] }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            <aside class="about-governance-card">
                <div class="about-governance-header">
                    <div class="contact-desk-header-top">
                        <span class="eyebrow eyebrow-dark">Corporate &amp; MCA Profile</span>
                        <span class="contact-sla-pill">
                            <span class="contact-sla-dot" aria-hidden="true"></span>
                            {{ config('company.company_status') }}
                        </span>
                    </div>
                    <h3>Corporate Contact &amp; Service Footprint</h3>
                </div>

                <div class="about-governance-body">
                    <dl class="about-governance-list">
                        <div>
                            <dt>Official Email</dt>
                            <dd><a href="mailto:{{ config('company.email') }}">{{ config('company.email') }}</a></dd>
                        </div>
                        <div>
                            <dt>Primary Service Footprint</dt>
                            <dd><span class="contact-coverage-pill">{{ config('company.service_region') }}</span></dd>
                        </div>
                        @foreach(config('company.directors') as $director)
                            <div>
                                <dt>Phone &mdash; {{ $director['name'] }}</dt>
                                <dd><a href="tel:{{ $director['phone_href'] }}"><strong>{{ $director['phone'] }}</strong></a></dd>
                            </div>
                        @endforeach
                        <div>
                            <dt>Registered Office</dt>
                            <dd>{{ config('company.address') }}</dd>
                        </div>
                        <div>
                            <dt>CIN &amp; Classification</dt>
                            <dd><code>{{ config('company.cin') }}</code> &middot; {{ config('company.company_class') }}</dd>
                        </div>
                    </dl>

                    <div class="about-governance-cta">
                        <a href="{{ route('quote.create') }}" class="btn btn-primary" style="inline-size:100%;">
                            Request a Site Survey
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <section class="section section-muted">
        <div class="container">
            <div class="section-header">
                <h2>Our Four Operational Pillars</h2>
                <p>Every contract is governed by documented processes so facility owners retain full visibility and zero compliance exposure.</p>
            </div>

            <div class="grid-4">
                <article class="about-pillar-card">
                    <span class="about-pillar-num">01</span>
                    <h3>Background-Verified Staff</h3>
                    <p>
                        Mandatory identity, address, and police verification dossiers maintained on site for every deployed associate.
                    </p>
                </article>
                <article class="about-pillar-card">
                    <span class="about-pillar-num">02</span>
                    <h3>Statutory Compliance</h3>
                    <p>
                        Timely EPF, ESIC, minimum wage compliance, and transparent monthly challan packs attached to billing.
                    </p>
                </article>
                <article class="about-pillar-card">
                    <span class="about-pillar-num">03</span>
                    <h3>EHS &amp; Safety Drills</h3>
                    <p>
                        PPE discipline, MSDS chemical safety sheets, Lockout-Tagout electrical procedures, and fire evacuation training.
                    </p>
                </article>
                <article class="about-pillar-card">
                    <span class="about-pillar-num">04</span>
                    <h3>Structured MIS Audits</h3>
                    <p>
                        Daily zone checklists, asset uptime logs, and monthly SLA performance reviews with client leadership.
                    </p>
                </article>
            </div>
        </div>
    </section>
@endsection
