@extends('layouts.admin')

@section('title', 'Settings & Governance | ' . config('company.short_name'))
@section('page_title', 'Settings & Corporate Governance')
@section('page_subtitle', 'MCA registration details, operations leadership roster, and portal environment diagnostics')

@section('content')
    <div class="admin-dashboard-grid">
        <section class="admin-panel-card">
            <div class="admin-panel-header">
                <h2>Corporate Entity &amp; MCA Profile</h2>
            </div>
            <dl class="ops-meta-grid" style="grid-template-columns:1fr;">
                <div class="ops-meta-item">
                    <dt>Legal Name</dt>
                    <dd>{{ $company['legal_name'] }}</dd>
                </div>
                <div class="ops-meta-item">
                    <dt>CIN &amp; ROC</dt>
                    <dd>{{ $company['cin'] }} &middot; {{ $company['roc_name'] }}</dd>
                </div>
                <div class="ops-meta-item">
                    <dt>Registered Office</dt>
                    <dd>{{ $company['address'] }}</dd>
                </div>
                <div class="ops-meta-item">
                    <dt>Official Contact</dt>
                    <dd>{{ $company['email'] }} &middot; {{ $company['phone_display'] }}</dd>
                </div>
            </dl>
        </section>

        <section class="admin-panel-card">
            <div class="admin-panel-header">
                <h2>Board of Directors &amp; Operations Leads</h2>
            </div>
            <div style="display:grid;gap:0.85rem;">
                @foreach($company['directors'] as $director)
                    <div class="ops-brief-box" style="margin-block:0;">
                        <strong>{{ $director['name'] }}</strong> &mdash; {{ $director['designation'] }}<br>
                        <span class="admin-cell-sub">DIN: {{ $director['din'] }} &middot; Appointed: {{ $director['appointed'] }}</span>
                    </div>
                @endforeach
            </div>

            <div style="margin-block-start:1.25rem;">
                <h3 style="font-size:0.86rem;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-muted);margin-block-end:0.55rem;">
                    Assignable Pipeline Leads
                </h3>
                <div class="ops-service-chips">
                    @foreach($leads as $lead)
                        <span class="ops-service-chip">{{ $lead }}</span>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="admin-panel-card">
            <div class="admin-panel-header">
                <h2>System &amp; Portal Status</h2>
            </div>
            <dl class="ops-meta-grid" style="grid-template-columns:1fr 1fr;">
                <div class="ops-meta-item">
                    <dt>Environment</dt>
                    <dd>{{ $systemInfo['environment'] }}</dd>
                </div>
                <div class="ops-meta-item">
                    <dt>Database Driver</dt>
                    <dd>{{ $systemInfo['db_connection'] }}</dd>
                </div>
                <div class="ops-meta-item">
                    <dt>PHP Version</dt>
                    <dd>{{ $systemInfo['php_version'] }}</dd>
                </div>
                <div class="ops-meta-item">
                    <dt>Laravel Version</dt>
                    <dd>{{ $systemInfo['laravel_version'] }}</dd>
                </div>
                <div class="ops-meta-item">
                    <dt>Stored Records</dt>
                    <dd>{{ $systemInfo['inquiries_count'] }} Inquiries / {{ $systemInfo['services_count'] }} Services / {{ $systemInfo['sectors_count'] }} Sectors</dd>
                </div>
                <div class="ops-meta-item">
                    <dt>Portal Passcode Env</dt>
                    <dd><code>SRV_ADMIN_PASSCODE</code></dd>
                </div>
            </dl>
        </section>
    </div>
@endsection

