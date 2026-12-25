@extends('layouts.app')

@section('title', 'Request a Site Survey & Quote | ' . config('company.short_name'))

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

            <aside style="display:grid;gap:1.35rem;">
                <div class="info-card">
                    <span class="eyebrow">Direct Corporate Desk</span>
                    <h2 style="font-size:1.35rem;margin-block:0.75rem 0.65rem;">{{ config('company.legal_name') }}</h2>
                    <p style="color:var(--text-secondary);font-size:0.94rem;margin-block-end:1rem;">
                        Prefer sending an RFP or BOQ directly by email? Reach our commercial proposals desk with your property specs.
                    </p>
                    <ul class="service-highlights" style="gap:0.7rem;margin-block-end:0;">
                        <li>
                            <strong>Email:</strong>
                            <a href="mailto:{{ config('company.email') }}">{{ config('company.email') }}</a>
                        </li>
                        @foreach(config('company.directors') as $director)
                            <li>
                                <strong>Phone ({{ $director['name'] }}):</strong>
                                <a href="tel:{{ $director['phone_href'] }}">{{ $director['phone'] }}</a>
                            </li>
                        @endforeach
                        <li>
                            <strong>Registered Office:</strong>
                            <span>{{ config('company.address') }}</span>
                        </li>
                        <li>
                            <strong>CIN:</strong>
                            <span>{{ config('company.cin') }}</span>
                        </li>
                        <li>
                            <strong>Coverage:</strong>
                            <span>{{ config('company.service_region') }}</span>
                        </li>
                    </ul>
                </div>

                <div class="info-card" style="background:var(--surface-muted);">
                    <h3 style="margin-block-end:0.65rem;">What Happens After Submission?</h3>
                    <ol style="padding-inline-start:1.25rem;display:grid;gap:0.55rem;color:var(--text-secondary);font-size:0.92rem;">
                        <li>Instant inquiry reference number generated (<code>SRV-2026-...</code>).</li>
                        <li>Site assessment call scheduled within 1 business day.</li>
                        <li>On-site technical &amp; manpower sizing walkthrough.</li>
                        <li>Itemized BOQ, statutory compliance checklist &amp; SLA draft delivered.</li>
                    </ol>
                </div>
            </aside>
        </div>
    </section>
@endsection
