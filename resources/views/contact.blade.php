@extends('layouts.app')

@section('title', 'Request a Site Survey & Quote | ' . config('company.short_name'))
@section('meta_description', 'Request a site survey, BOQ, or facility management proposal from Smart Rise Ventures. Contact info@srvind.in or call our Gurugram corporate desk for Delhi-NCR & PAN India service.')
@section('meta_keywords', 'Request Facility Management Quote, Facility Site Survey Gurugram, IFM Proposal BOQ India, Housekeeping AMC Quote Delhi NCR, Security Manpower Tender Quote, info@srvind.in')

@section('content')
    <section class="hero" style="padding-block:clamp(2.25rem, 4vw, 3.5rem);">
        <div class="container">
            <span class="eyebrow eyebrow-dark">Proposal &amp; Site Assessment</span>
            <h1 style="margin-block:0.85rem 0.75rem;">Request a Tailored Facility Proposal</h1>
            <p class="hero-lead">
                Select one or more of our nine facility services below. Our Gurugram operations team will review your site requirements and schedule a complimentary walkthrough.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container grid-2" style="align-items:start;">
            <form
                class="form-card"
                action="{{ route('quote.store') }}"
                method="POST"
                aria-labelledby="quote-form-heading"
                data-validate-after-interaction
            >
                @csrf

                <div class="visually-hidden" aria-hidden="true">
                    <label for="website_url">Website</label>
                    <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
                </div>

                <h2 id="quote-form-heading" style="margin-block-end:0.4rem;">Facility &amp; Service Inquiry</h2>
                <p style="color:var(--text-secondary);font-size:0.93rem;margin-block-end:1.5rem;">
                    Fields marked with <span class="req-star">*</span> are required.
                </p>

                @if($errors->any())
                    <div class="alert-banner alert-error" role="alert">
                        <span role="img" aria-label="Error">&#10060;</span>
                        <div>
                            <strong>Please review the highlighted details below:</strong>
                            <ul style="margin-block:0.35rem 0 0;padding-inline-start:1.2rem;">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <div class="form-grid-2">
                    <div class="field">
                        <label for="full_name">Full name <span class="req-star" aria-hidden="true">*</span></label>
                        <input
                            type="text"
                            id="full_name"
                            name="full_name"
                            value="{{ old('full_name') }}"
                            required
                            minlength="2"
                            autocomplete="name"
                            enterkeyhint="next"
                            data-error="full_name-error"
                        >
                        <div id="full_name-error" class="error-msg">
                            <span role="img" aria-label="Error">&#10060;</span> Enter your full name (at least 2 characters).
                        </div>
                    </div>

                    <div class="field">
                        <label for="company_name">Organization / RWA name <span class="req-star" aria-hidden="true">*</span></label>
                        <input
                            type="text"
                            id="company_name"
                            name="company_name"
                            value="{{ old('company_name') }}"
                            required
                            minlength="2"
                            autocomplete="organization"
                            enterkeyhint="next"
                            data-error="company_name-error"
                        >
                        <div id="company_name-error" class="error-msg">
                            <span role="img" aria-label="Error">&#10060;</span> Enter your company or society name.
                        </div>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="field">
                        <label for="email">Work email <span class="req-star" aria-hidden="true">*</span></label>
                        <span id="email-hint" class="hint">Format: name@company.com</span>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                            autocorrect="off"
                            autocapitalize="none"
                            spellcheck="false"
                            aria-describedby="email-hint"
                            enterkeyhint="next"
                            data-error="email-error"
                        >
                        <div id="email-error" class="error-msg">
                            <span role="img" aria-label="Error">&#10060;</span> Enter a valid email address (e.g., you@company.com).
                        </div>
                    </div>

                    <div class="field">
                        <label for="phone">Phone number <span class="req-star" aria-hidden="true">*</span></label>
                        <span id="phone-hint" class="hint">Include STD/country code if outside NCR</span>
                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            required
                            pattern="[0-9+\-\s()]{8,25}"
                            autocomplete="tel"
                            inputmode="tel"
                            aria-describedby="phone-hint"
                            enterkeyhint="next"
                            data-error="phone-error"
                        >
                        <div id="phone-error" class="error-msg">
                            <span role="img" aria-label="Error">&#10060;</span> Enter an 8 to 25 character phone number.
                        </div>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="field">
                        <label for="city">Site location / City <span class="req-star" aria-hidden="true">*</span></label>
                        <input
                            type="text"
                            id="city"
                            name="city"
                            value="{{ old('city', 'Gurugram, Haryana') }}"
                            required
                            autocomplete="address-level2"
                            enterkeyhint="next"
                            data-error="city-error"
                        >
                        <div id="city-error" class="error-msg">
                            <span role="img" aria-label="Error">&#10060;</span> Enter the facility city or locality.
                        </div>
                    </div>

                    <div class="field">
                        <label for="area_sqft">Facility area / Headcount</label>
                        <input
                            type="text"
                            id="area_sqft"
                            name="area_sqft"
                            value="{{ old('area_sqft') }}"
                            placeholder="e.g., 50,000 sq. ft. / 12 staff"
                            enterkeyhint="next"
                        >
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="field">
                        <label for="facility_type">Facility type <span class="req-star" aria-hidden="true">*</span></label>
                        <select id="facility_type" name="facility_type" required data-error="facility_type-error">
                            <option value="">Select property category</option>
                            @foreach($facilityTypes as $type)
                                <option value="{{ $type }}" @selected(old('facility_type') === $type)>{{ $type }}</option>
                            @endforeach
                        </select>
                        <div id="facility_type-error" class="error-msg">
                            <span role="img" aria-label="Error">&#10060;</span> Select your property category.
                        </div>
                    </div>

                    <div class="field">
                        <label for="timeline">Mobilization timeline <span class="req-star" aria-hidden="true">*</span></label>
                        <select id="timeline" name="timeline" required data-error="timeline-error">
                            @foreach($timelines as $timeline)
                                <option value="{{ $timeline }}" @selected(old('timeline') === $timeline)>{{ $timeline }}</option>
                            @endforeach
                        </select>
                        <div id="timeline-error" class="error-msg">
                            <span role="img" aria-label="Error">&#10060;</span> Choose a mobilization timeline.
                        </div>
                    </div>
                </div>

                @php
                    $oldServices = old('selected_services', $preselectedTitle ? [$preselectedTitle] : []);
                @endphp

                <fieldset class="service-picker">
                    <legend>Required Services (Select at least one) <span class="req-star" aria-hidden="true">*</span></legend>
                    <div class="checkbox-grid">
                        @foreach($services as $svc)
                            <div class="checkbox-tile">
                                <input
                                    type="checkbox"
                                    id="svc-{{ $svc->id }}"
                                    name="selected_services[]"
                                    value="{{ $svc->title }}"
                                    @checked(in_array($svc->title, $oldServices, true))
                                >
                                <label for="svc-{{ $svc->id }}">{{ $svc->order_number }}. {{ $svc->title }}</label>
                            </div>
                        @endforeach
                    </div>
                    @error('selected_services')
                        <div class="error-msg is-server-error" style="margin-block-start:0.65rem;">
                            <span role="img" aria-label="Error">&#10060;</span> {{ $message }}
                        </div>
                    @enderror
                </fieldset>

                <div class="field">
                    <label for="message">Shift details, SLA expectations, or site notes</label>
                    <textarea
                        id="message"
                        name="message"
                        placeholder="Share number of shifts, special equipment needs, or preferred walkthrough date..."
                    >{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="inline-size:100%;">
                    Submit Site Survey Request
                </button>
            </form>

            <aside class="contact-aside">
                <div class="contact-desk-card">
                    <div class="contact-desk-header">
                        <div class="contact-desk-header-top">
                            <span class="eyebrow eyebrow-dark">Direct Corporate Desk</span>
                            <span class="contact-sla-pill">
                                <span class="contact-sla-dot" aria-hidden="true"></span>
                                1-Day SLA
                            </span>
                        </div>
                        <h2>{{ config('company.legal_name') }}</h2>
                        <p>
                            Prefer sending an RFP or BOQ directly? Connect with our leadership &amp; commercial proposals desk.
                        </p>
                    </div>

                    <div class="contact-desk-body">
                        <a href="mailto:{{ config('company.email') }}" class="contact-channel-tile">
                            <span class="contact-channel-icon" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 7l-10 6L2 7"/></svg>
                            </span>
                            <span class="contact-channel-meta">
                                <span class="contact-channel-label">Commercial Proposals &amp; RFPs</span>
                                <span class="contact-channel-value">{{ config('company.email') }}</span>
                            </span>
                            <span class="contact-channel-arrow" aria-hidden="true">&rarr;</span>
                        </a>

                        <div class="contact-directors-block">
                            <div class="contact-section-label">Direct Leadership Lines</div>
                            <div class="contact-directors-grid">
                                @foreach(config('company.directors') as $director)
                                    <a href="tel:{{ $director['phone_href'] }}" class="contact-director-card">
                                        <div class="contact-director-name">{{ $director['name'] }}</div>
                                        <div class="contact-director-role">{{ $director['designation'] }}</div>
                                        <div class="contact-director-phone">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                            <span>{{ $director['phone'] }}</span>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <dl class="contact-office-meta">
                            <div>
                                <dt>Registered Office</dt>
                                <dd>{{ config('company.address') }}</dd>
                            </div>
                            <div class="contact-office-row">
                                <div>
                                    <dt>Corporate ID (CIN)</dt>
                                    <dd><code>{{ config('company.cin') }}</code></dd>
                                </div>
                                <div>
                                    <dt>Service Coverage</dt>
                                    <dd><span class="contact-coverage-pill">{{ config('company.service_region') }}</span></dd>
                                </div>
                            </div>
                        </dl>
                    </div>
                </div>

                <div class="contact-timeline-card">
                    <div class="contact-timeline-head">
                        <span class="eyebrow">Onboarding Workflow</span>
                        <h3>What Happens After Submission?</h3>
                    </div>
                    <ol class="contact-timeline-list">
                        <li>
                            <span class="contact-step-num">01</span>
                            <div>
                                <strong>Instant Reference Generated</strong>
                                <p>Receive a tracked inquiry ID (<code>SRV-2026-...</code>) for your RFP.</p>
                            </div>
                        </li>
                        <li>
                            <span class="contact-step-num">02</span>
                            <div>
                                <strong>Assessment Call Within 1 Business Day</strong>
                                <p>A director or operations lead reviews your site scope &amp; shift matrix.</p>
                            </div>
                        </li>
                        <li>
                            <span class="contact-step-num">03</span>
                            <div>
                                <strong>On-Site Technical Walkthrough</strong>
                                <p>Physical inspection for headcount sizing, equipment, and SLA mapping.</p>
                            </div>
                        </li>
                        <li>
                            <span class="contact-step-num">04</span>
                            <div>
                                <strong>Itemized BOQ &amp; Compliance Pack</strong>
                                <p>Transparent commercial proposal with statutory compliance &amp; SLA draft.</p>
                            </div>
                        </li>
                    </ol>
                </div>
            </aside>
        </div>
    </section>
@endsection
