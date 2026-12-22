@extends('layouts.app')

@section('title', 'Company & MCA Governance | ' . config('company.short_name'))

@section('content')
    <section class="hero" style="padding-block:clamp(2.25rem, 4vw, 3.5rem);">
        <div class="container">
            <span class="eyebrow eyebrow-dark">Corporate Governance &amp; Leadership</span>
            <h1 style="margin-block:0.85rem 0.75rem;">{{ config('company.legal_name') }}</h1>
            <p class="hero-lead">
                Incorporated under the Ministry of Corporate Affairs (ROC Haryana) and headquartered in Gurugram, SRV Facility Management delivers disciplined, audit-ready operations across {{ $serviceCount }} specialized service verticals.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container grid-2" style="align-items:start;">
            <div>
                <span class="eyebrow">Who We Are</span>
                <h2 style="margin-block:0.75rem 1rem;">Built for Statutory Transparency &amp; Operational Continuity</h2>
                <p style="color:var(--text-secondary);margin-block-end:1rem;">
                    Modern commercial, industrial, and residential assets demand more than ad-hoc labor contractors. {{ config('company.legal_name') }} was established to provide enterprises with a single, legally compliant, SLA-driven partner capable of managing both soft hospitality and technical engineering.
                </p>
                <p style="color:var(--text-secondary);margin-block-end:1.5rem;">
                    Operating from Bhondsi, Badshahpur in Gurugram, our field supervisors conduct scheduled quality walks, oversee statutory PF/ESIC compliance, and coordinate rapid-response maintenance teams across Delhi-NCR.
                </p>

                <h3 style="margin-block-end:0.9rem;">Promoter Directors</h3>
                <div class="grid-2" style="gap:1rem;">
                    @foreach(config('company.directors') as $director)
                        <article class="info-card director-card">
                            <span class="director-monogram" aria-hidden="true">
                                {{ collect(explode(' ', $director['name']))->map(fn ($p) => substr($p, 0, 1))->implode('') }}
                            </span>
                            <div>
                                <div class="service-category-label">{{ $director['designation'] }}</div>
                                <h4 style="font-size:1.15rem;margin-block-end:0.35rem;">{{ $director['name'] }}</h4>
                                <p style="font-size:0.88rem;color:var(--text-secondary);">
                                    DIN: <strong>{{ $director['din'] }}</strong><br>
                                    Appointed: {{ $director['appointed'] }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <caption>Ministry of Corporate Affairs (MCA) Registration Profile</caption>
                    <tbody>
                        <tr>
                            <th scope="row">Company Legal Name</th>
                            <td>{{ config('company.legal_name') }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Corporate Identification Number (CIN)</th>
                            <td><strong>{{ config('company.cin') }}</strong></td>
                        </tr>
                        <tr>
                            <th scope="row">Registration Number</th>
                            <td>{{ config('company.registration_number') }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Registrar of Companies (ROC)</th>
                            <td>{{ config('company.roc_name') }} ({{ config('company.rd_name') }})</td>
                        </tr>
                        <tr>
                            <th scope="row">Date of Incorporation</th>
                            <td>{{ config('company.incorporation_date') }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Company Class &amp; Status</th>
                            <td>{{ config('company.company_class') }} &middot; {{ config('company.company_category') }} ({{ config('company.company_status') }})</td>
                        </tr>
                        <tr>
                            <th scope="row">Registered Office Address</th>
                            <td>{{ config('company.address') }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Official Email</th>
                            <td><a href="mailto:{{ config('company.email') }}">{{ config('company.email') }}</a></td>
                        </tr>
                        <tr>
                            <th scope="row">Primary Service Footprint</th>
                            <td>{{ config('company.service_region') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="section section-muted">
        <div class="container">
            <div class="section-header">
                <h2>Our Four Operational Pillars</h2>
                <p>Every contract is governed by documented processes so facility owners retain full visibility and zero compliance exposure.</p>
            </div>

            <div class="grid-4">
                <article class="info-card">
                    <h3>1. Background-Verified Staff</h3>
                    <p style="font-size:0.92rem;color:var(--text-secondary);margin-block-start:0.5rem;">
                        Mandatory identity, address, and police verification dossiers maintained on site for every deployed associate.
                    </p>
                </article>
                <article class="info-card">
                    <h3>2. Statutory Compliance</h3>
                    <p style="font-size:0.92rem;color:var(--text-secondary);margin-block-start:0.5rem;">
                        Timely EPF, ESIC, minimum wage compliance, and transparent monthly challan packs attached to billing.
                    </p>
                </article>
                <article class="info-card">
                    <h3>3. EHS &amp; Safety Drills</h3>
                    <p style="font-size:0.92rem;color:var(--text-secondary);margin-block-start:0.5rem;">
                        PPE discipline, MSDS chemical safety sheets, Lockout-Tagout electrical procedures, and fire evacuation training.
                    </p>
                </article>
                <article class="info-card">
                    <h3>4. Structured MIS Audits</h3>
                    <p style="font-size:0.92rem;color:var(--text-secondary);margin-block-start:0.5rem;">
                        Daily zone checklists, asset uptime logs, and monthly SLA performance reviews with client leadership.
                    </p>
                </article>
            </div>
        </div>
    </section>
@endsection
