@extends('layouts.app')

@section('title', 'Operations Command | ' . config('company.short_name'))

@section('content')
    <section class="ops-banner">
        <div class="container ops-banner-inner">
            <div>
                <span class="eyebrow eyebrow-dark">SRV Operations Command &middot; {{ config('company.cin') }}</span>
                <h1>Client Quote &amp; Site Survey Pipeline</h1>
                <p>
                    Manage incoming facility RFPs, assign operational leads, track site walkthroughs, and export commercial leads.
                </p>
            </div>

            <div class="ops-actions">
                <a
                    href="{{ route('admin.inquiries.export', array_filter(['status' => $statusFilter, 'q' => $searchQuery])) }}"
                    class="btn btn-primary"
                    data-no-loader
                >
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="M7 10l5 5 5-5"/><path d="M12 15V3"/></svg>
                    Export CSV
                </a>
                <a href="{{ route('quote.create') }}" class="btn btn-outline-light">
                    + New Client Inquiry
                </a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light">Sign Out</button>
                </form>
            </div>
        </div>
    </section>

    <section class="section" style="padding-block:clamp(1.75rem, 3vw, 2.75rem);">
        <div class="container">
            @if(session('status'))
                <div class="alert-banner alert-success" role="status">
                    <span role="img" aria-label="Success">&#9989;</span>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <div class="ops-kpi-grid" aria-label="Pipeline stage summary">
                <a
                    href="{{ route('admin.inquiries.index', array_filter(['q' => $searchQuery])) }}"
                    class="ops-kpi-card {{ $statusFilter === '' ? 'is-active' : '' }}"
                >
                    <span class="ops-kpi-label">Total Pipeline</span>
                    <span class="ops-kpi-value">{{ $counts['all'] }}</span>
                </a>
                @foreach($statuses as $key => $label)
                    <a
                        href="{{ route('admin.inquiries.index', array_filter(['status' => $key, 'q' => $searchQuery])) }}"
                        class="ops-kpi-card {{ $statusFilter === $key ? 'is-active' : '' }}"
                    >
                        <span class="ops-kpi-label">{{ $label }}</span>
                        <span class="ops-kpi-value">{{ $counts[$key] ?? 0 }}</span>
                    </a>
                @endforeach
            </div>

            <div class="ops-toolbar">
                <search style="flex:1 1 22rem;">
                    <form action="{{ route('admin.inquiries.index') }}" method="GET" class="ops-search-form">
                        @if($statusFilter !== '')
                            <input type="hidden" name="status" value="{{ $statusFilter }}">
                        @endif
                        <label for="ops-search" class="visually-hidden">Search inquiries by reference, company, contact, city, or service</label>
                        <input
                            type="search"
                            id="ops-search"
                            name="q"
                            value="{{ $searchQuery }}"
                            placeholder="Search by ref code, company, city, lead, or service..."
                            autocorrect="off"
                            autocapitalize="none"
                            spellcheck="false"
                        >
                        <button type="submit" class="btn btn-navy" style="min-block-size:44px;padding-block:0.5rem;">Search</button>
                        @if($searchQuery !== '' || $statusFilter !== '')
                            <a href="{{ route('admin.inquiries.index') }}" class="btn btn-outline-dark" style="min-block-size:44px;padding-block:0.5rem;">Reset</a>
                        @endif
                    </form>
                </search>

                <div style="font-size:0.88rem;font-weight:700;color:var(--text-secondary);">
                    Showing {{ $inquiries->count() }} {{ $inquiries->count() === 1 ? 'inquiry' : 'inquiries' }}
                    @if($statusFilter !== '')
                        &middot; Stage: {{ $statuses[$statusFilter] ?? $statusFilter }}
                    @endif
                </div>
            </div>

            @if($inquiries->isEmpty())
                <div class="info-card" style="text-align:center;padding:3rem 1.5rem;">
                    <h2>No matching inquiries found</h2>
                    <p style="color:var(--text-secondary);margin-block:0.5rem 1.25rem;">
                        Clear your active search or stage filter, or log a new inquiry directly.
                    </p>
                    <a href="{{ route('admin.inquiries.index') }}" class="btn btn-navy">Show Full Pipeline</a>
                </div>
            @else
                <div style="display:grid;gap:1.35rem;">
                    @foreach($inquiries as $inquiry)
                        <article class="ops-inquiry-card is-status-{{ $inquiry->status }}">
                            <div class="ops-card-header">
                                <div>
                                    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:0.6rem;">
                                        <span class="ops-ref-pill">{{ $inquiry->reference_code }}</span>
                                        <span style="font-size:0.83rem;color:var(--text-muted);font-weight:600;">
                                            Submitted {{ $inquiry->created_at?->diffForHumans() ?? 'recently' }}
                                            @if($inquiry->created_at)
                                                ({{ $inquiry->created_at->format('d M Y, h:i A') }})
                                            @endif
                                        </span>
                                    </div>
                                    <h2 class="ops-company-title">
                                        {{ $inquiry->company_name }}
                                        <span style="font-weight:500;color:var(--text-secondary);font-size:1rem;">&mdash; {{ $inquiry->full_name }}</span>
                                    </h2>
                                </div>

                                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:0.55rem;">
                                    @if($inquiry->assigned_lead)
                                        <span class="eyebrow" style="text-transform:none;letter-spacing:0;">
                                            Lead: {{ $inquiry->assigned_lead }}
                                        </span>
                                    @endif
                                    <span class="status-badge status-{{ $inquiry->status }}">
                                        {{ $statuses[$inquiry->status] ?? $inquiry->status }}
                                    </span>
                                </div>
                            </div>

                            <dl class="ops-meta-grid">
                                <div class="ops-meta-item">
                                    <dt>Client Email &amp; Phone</dt>
                                    <dd>
                                        <a href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a><br>
                                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $inquiry->phone) }}" style="color:var(--text-primary);font-weight:500;">{{ $inquiry->phone }}</a>
                                    </dd>
                                </div>
                                <div class="ops-meta-item">
                                    <dt>Facility &amp; Location</dt>
                                    <dd>{{ $inquiry->facility_type }}<br><span style="font-weight:500;color:var(--text-secondary);">{{ $inquiry->city }}</span></dd>
                                </div>
                                <div class="ops-meta-item">
                                    <dt>Scale / Area</dt>
                                    <dd>{{ $inquiry->area_sqft ?: 'To be measured on site' }}</dd>
                                </div>
                                <div class="ops-meta-item">
                                    <dt>Mobilization Timeline</dt>
                                    <dd>{{ $inquiry->timeline }}</dd>
                                </div>
                            </dl>

                            <div class="ops-service-chips" aria-label="Requested services">
                                @foreach($inquiry->selected_services ?? [] as $svcName)
                                    <span class="ops-service-chip">{{ $svcName }}</span>
                                @endforeach
                            </div>

                            @if($inquiry->message)
                                <div class="ops-brief-box">
                                    <strong style="color:var(--navy-950);">Client Brief:</strong> {{ $inquiry->message }}
                                </div>
                            @endif

                            <form action="{{ route('admin.inquiries.update', $inquiry) }}" method="POST" class="ops-workflow-form">
                                @csrf
                                @method('PATCH')
                                <div class="field" style="margin-block-end:0;">
                                    <label for="status-{{ $inquiry->id }}">Workflow stage</label>
                                    <select id="status-{{ $inquiry->id }}" name="status">
                                        @foreach($statuses as $key => $label)
                                            <option value="{{ $key }}" @selected($inquiry->status === $key)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="field" style="margin-block-end:0;">
                                    <label for="lead-{{ $inquiry->id }}">Assigned lead</label>
                                    <select id="lead-{{ $inquiry->id }}" name="assigned_lead">
                                        <option value="">Unassigned</option>
                                        @foreach($leads as $lead)
                                            <option value="{{ $lead }}" @selected($inquiry->assigned_lead === $lead)>{{ $lead }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="field" style="margin-block-end:0;">
                                    <label for="notes-{{ $inquiry->id }}">Internal operations notes</label>
                                    <input
                                        type="text"
                                        id="notes-{{ $inquiry->id }}"
                                        name="admin_notes"
                                        value="{{ $inquiry->admin_notes }}"
                                        placeholder="Record walkthrough date, BOQ status, or follow-up notes..."
                                    >
                                </div>

                                <button type="submit" class="btn btn-navy" style="min-block-size:48px;">Save Update</button>
                            </form>

                            <div class="ops-card-footer-actions">
                                <span>Last updated {{ $inquiry->updated_at?->diffForHumans() ?? 'just now' }}</span>
                                <div style="display:flex;flex-wrap:wrap;gap:0.65rem;align-items:center;">
                                    <a
                                        href="mailto:{{ $inquiry->email }}?subject={{ rawurlencode('SRV Facility Management Proposal — ' . $inquiry->reference_code) }}"
                                        class="card-link"
                                    >
                                        Email Client
                                    </a>
                                    <button
                                        type="button"
                                        class="btn-danger-ghost"
                                        data-delete-inquiry
                                        data-delete-url="{{ route('admin.inquiries.destroy', $inquiry) }}"
                                        data-delete-label="{{ $inquiry->reference_code }} ({{ $inquiry->company_name }})"
                                    >
                                        Remove
                                    </button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <dialog id="delete-inquiry-dialog" class="ops-dialog" aria-labelledby="delete-dialog-title">
        <h2 id="delete-dialog-title" style="font-size:1.25rem;margin-block-end:0.5rem;">Remove Inquiry?</h2>
        <p style="color:var(--text-secondary);font-size:0.94rem;margin-block-end:1.25rem;">
            Are you sure you want to permanently remove <strong id="delete-inquiry-target">this inquiry</strong> from the operations queue?
        </p>
        <form id="delete-inquiry-form" method="POST" style="display:flex;justify-content:flex-end;gap:0.75rem;">
            @csrf
            @method('DELETE')
            <button type="button" id="cancel-delete-inquiry" class="btn btn-outline-dark" style="min-block-size:42px;">Cancel</button>
            <button type="submit" class="btn-danger-ghost" style="min-block-size:42px;padding-inline:1rem;">Confirm Remove</button>
        </form>
    </dialog>
@endsection
