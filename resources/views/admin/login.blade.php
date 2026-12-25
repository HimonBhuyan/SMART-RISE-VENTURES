@extends('layouts.app')

@section('title', 'Operations Portal Sign In | ' . config('company.short_name'))
@section('robots', 'noindex, nofollow')

@section('content')
    <section class="section">
        <div class="container">
            <div class="ops-login-shell">
                <div class="ops-login-brand">
                    <div>
                        <span class="eyebrow eyebrow-dark">Internal Command Desk</span>
                        <h1>SRV Operations &amp; RFP Pipeline</h1>
                        <p>
                            Authorized portal for {{ config('company.legal_name') }} leadership and operations coordinators to review client site-survey inquiries, assign leads, update BOQ stages, and export pipeline reports.
                        </p>
                    </div>

                    <div style="margin-block-start:2rem;padding-block-start:1.25rem;border-block-start:1px solid rgb(255 255 255 / 0.14);font-size:0.86rem;color:var(--text-on-dark-muted);">
                        <div><strong style="color:var(--gold-400);">CIN:</strong> {{ config('company.cin') }}</div>
                        <div style="margin-block-start:0.25rem;"><strong style="color:var(--gold-400);">Directors:</strong> Mrs. Preeti Bhuker &amp; Mr. Sunil Gahlot</div>
                    </div>
                </div>

                <form class="form-card" action="{{ route('admin.login.submit') }}" method="POST" aria-labelledby="ops-login-heading" style="display:flex;flex-direction:column;justify-content:center;">
                    @csrf
                    <span class="eyebrow">Secure Session Access</span>
                    <h2 id="ops-login-heading" style="font-size:1.65rem;margin-block:0.75rem 0.45rem;">Sign In to Operations Portal</h2>
                    <p style="color:var(--text-secondary);font-size:0.93rem;margin-block-end:1.35rem;">
                        Enter the configured operations passcode to manage live client inquiries.
                    </p>

                    @if($errors->any())
                        <div class="alert-banner alert-error" role="alert">
                            <span role="img" aria-label="Error">&#10060;</span>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    <div class="field">
                        <label for="passcode">Operations passcode</label>
                        <div class="password-row">
                            <input
                                type="password"
                                id="passcode"
                                name="passcode"
                                required
                                autocomplete="current-password"
                                aria-describedby="passcode-hint passcode-toggle-warning"
                            >
                            <button
                                type="button"
                                class="btn btn-outline-dark"
                                style="min-block-size:48px;padding-inline:1rem;"
                                aria-pressed="false"
                                aria-label="Show passcode"
                                data-password-toggle
                            >
                                Show
                            </button>
                        </div>
                        <span id="passcode-toggle-warning" class="visually-hidden">Activating Show will display the passcode on screen.</span>
                        <span id="passcode-hint" class="hint">
                            Default local passcode: <code>SRV@2026</code> (configurable via <code>SRV_ADMIN_PASSCODE</code>)
                        </span>
                    </div>

                    <button type="submit" class="btn btn-navy" style="inline-size:100%;">
                        Enter Operations Command
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
