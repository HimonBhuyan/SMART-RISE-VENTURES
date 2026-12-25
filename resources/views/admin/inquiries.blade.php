@extends('layouts.admin')

@section('title', 'Inquiries & RFPs | ' . config('company.short_name'))
@section('page_title', 'Client Quote & Site Survey Pipeline')
@section('page_subtitle', 'Filter, assign leads, update BOQ stages, run bulk actions, and export commercial leads')

@section('content')
    <div class="ops-kpi-grid" aria-label="Pipeline stage summary">
        <a
            href="{{ route('admin.inquiries.index', array_filter(['q' => $searchQuery, 'lead' => $leadFilter, 'sort' => $sortBy, 'view' => $viewMode])) }}"
            class="ops-kpi-card {{ $statusFilter === '' ? 'is-active' : '' }}"
        >
            <span class="ops-kpi-label">Total Pipeline</span>
            <span class="ops-kpi-value">{{ $counts['all'] }}</span>
        </a>
        @foreach($statuses as $key => $label)
            <a
                href="{{ route('admin.inquiries.index', array_filter(['status' => $key, 'q' => $searchQuery, 'lead' => $leadFilter, 'sort' => $sortBy, 'view' => $viewMode])) }}"
                class="ops-kpi-card {{ $statusFilter === $key ? 'is-active' : '' }}"
            >
                <span class="ops-kpi-label">{{ $label }}</span>
                <span class="ops-kpi-value">{{ $counts[$key] ?? 0 }}</span>
            </a>
        @endforeach
    </div>

    <div class="admin-panel-card" style="margin-block-end:1.35rem;padding:1.1rem 1.25rem;">
        <form action="{{ route('admin.inquiries.index') }}" method="GET" class="admin-filter-bar">
            <input type="hidden" name="view" value="{{ $viewMode }}">
            @if($statusFilter !== '')
                <input type="hidden" name="status" value="{{ $statusFilter }}">
            @endif

            <div class="admin-filter-search">
                <label for="ops-search" class="visually-hidden">Search inquiries</label>
                <input
                    type="search"
                    id="ops-search"
                    name="q"
                    value="{{ $searchQuery }}"
                    placeholder="Search ref code, company, contact, city, or service..."
                    autocorrect="off"
                    autocapitalize="none"
                    spellcheck="false"
                >
            </div>

            <div class="admin-filter-select">
                <label for="ops-lead-filter" class="visually-hidden">Filter by lead</label>
                <select id="ops-lead-filter" name="lead">
                    <option value="">All Leads</option>
                    <option value="unassigned" @selected($leadFilter === 'unassigned')>Unassigned Only</option>
                    @foreach($leads as $lead)
                        <option value="{{ $lead }}" @selected($leadFilter === $lead)>{{ $lead }}</option>
                    @endforeach
                </select>
            </div>

            <div class="admin-filter-select">
                <label for="ops-sort" class="visually-hidden">Sort order</label>
                <select id="ops-sort" name="sort">
                    <option value="latest" @selected($sortBy === 'latest')>Newest First</option>
                    <option value="oldest" @selected($sortBy === 'oldest')>Oldest First</option>
                    <option value="company" @selected($sortBy === 'company')>Company (A–Z)</option>
                </select>
            </div>

            <button type="submit" class="btn btn-navy admin-btn-sm">Apply</button>

            @if($searchQuery !== '' || $statusFilter !== '' || $leadFilter !== '' || $sortBy !== 'latest')
                <a href="{{ route('admin.inquiries.index', ['view' => $viewMode]) }}" class="btn btn-outline-dark admin-btn-sm">Reset</a>
            @endif

            <div class="admin-filter-actions">
                <div class="admin-view-switch" role="group" aria-label="View mode">
                    <a
                        href="{{ route('admin.inquiries.index', array_filter(['status' => $statusFilter, 'lead' => $leadFilter, 'q' => $searchQuery, 'sort' => $sortBy, 'view' => 'cards'])) }}"
                        class="admin-view-btn {{ $viewMode === 'cards' ? 'is-active' : '' }}"
                    >Cards</a>
                    <a
                        href="{{ route('admin.inquiries.index', array_filter(['status' => $statusFilter, 'lead' => $leadFilter, 'q' => $searchQuery, 'sort' => $sortBy, 'view' => 'table'])) }}"
                        class="admin-view-btn {{ $viewMode === 'table' ? 'is-active' : '' }}"
                    >Table</a>
                </div>
                <a
                    href="{{ route('admin.inquiries.export', array_filter(['status' => $statusFilter, 'lead' => $leadFilter, 'q' => $searchQuery, 'sort' => $sortBy])) }}"
                    class="btn btn-primary admin-btn-sm"
                >
                    Export CSV
                </a>
            </div>
        </form>

        <div class="admin-filter-summary">
            <span>
                Showing <strong>{{ $inquiries->count() }}</strong> {{ $inquiries->count() === 1 ? 'inquiry' : 'inquiries' }}
                @if($statusFilter !== '') &middot; Stage: <strong>{{ $statuses[$statusFilter] ?? $statusFilter }}</strong> @endif
                @if($leadFilter !== '') &middot; Lead: <strong>{{ $leadFilter === 'unassigned' ? 'Unassigned' : $leadFilter }}</strong> @endif
            </span>
        </div>
    </div>

    @if($inquiries->isEmpty())
        <div class="admin-panel-card" style="text-align:center;padding:3rem 1.5rem;">
            <h2>No matching inquiries found</h2>
            <p style="color:var(--text-secondary);margin-block:0.5rem 1.25rem;">
                Clear your active filters or log a new client inquiry directly.
            </p>
            <div style="display:flex;justify-content:center;gap:0.75rem;flex-wrap:wrap;">
                <a href="{{ route('admin.inquiries.index') }}" class="btn btn-outline-dark">Show Full Pipeline</a>
                <a href="{{ route('admin.inquiries.create') }}" class="btn btn-navy">+ Log Client Inquiry</a>
            </div>
        </div>
    @else
        <form id="bulk-inquiry-form" action="{{ route('admin.inquiries.bulk') }}" method="POST" class="admin-bulk-bar" hidden>
            @csrf
            <div class="admin-bulk-count"><strong data-bulk-count>0</strong> selected</div>
            <select name="bulk_action" data-bulk-action aria-label="Bulk action">
                <option value="status">Change Stage...</option>
                <option value="lead">Assign Lead...</option>
                <option value="delete">Remove Selected</option>
            </select>
            <select name="bulk_status" data-bulk-status aria-label="Target stage">
                @foreach($statuses as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
            <select name="bulk_lead" data-bulk-lead aria-label="Target lead" hidden>
                <option value="">Unassigned</option>
                @foreach($leads as $lead)
                    <option value="{{ $lead }}">{{ $lead }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-navy admin-btn-sm">Run Bulk Action</button>
        </form>

        @if($viewMode === 'table')
            <div class="admin-panel-card" style="padding:0;overflow:hidden;">
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th style="width:40px;"><input type="checkbox" data-bulk-select-all aria-label="Select all inquiries"></th>
                                <th>Reference</th>
                                <th>Company &amp; Contact</th>
                                <th>Facility &amp; City</th>
                                <th>Services</th>
                                <th>Lead</th>
                                <th>Stage</th>
                                <th>Submitted</th>
                                <th style="text-align:end;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($inquiries as $inquiry)
                                <tr>
                                    <td>
                                        <input type="checkbox" name="ids[]" value="{{ $inquiry->id }}" form="bulk-inquiry-form" data-bulk-checkbox aria-label="Select {{ $inquiry->reference_code }}">
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="ops-ref-pill" style="text-decoration:none;">
                                            {{ $inquiry->reference_code }}
                                        </a>
                                    </td>
                                    <td>
                                        <strong>{{ $inquiry->company_name }}</strong><br>
                                        <span class="admin-cell-sub">{{ $inquiry->full_name }} &middot; {{ $inquiry->phone }}</span>
                                    </td>
                                    <td>
                                        {{ $inquiry->facility_type }}<br>
                                        <span class="admin-cell-sub">{{ $inquiry->city }}</span>
                                    </td>
                                    <td>
                                        <span class="admin-cell-sub">
                                            {{ count($inquiry->selected_services ?? []) }} services
                                            @if(!empty($inquiry->selected_services))
                                                ({{ $inquiry->selected_services[0] }}{{ count($inquiry->selected_services) > 1 ? ', +' . (count($inquiry->selected_services) - 1) : '' }})
                                            @endif
                                        </span>
                                    </td>
                                    <td>{{ $inquiry->assigned_lead ?: 'Unassigned' }}</td>
                                    <td>
                                        <span class="status-badge status-{{ $inquiry->status }}">
                                            {{ $statuses[$inquiry->status] ?? $inquiry->status }}
                                        </span>
                                    </td>
                                    <td class="admin-cell-sub">{{ $inquiry->created_at?->format('d M Y') ?? '—' }}</td>
                                    <td style="text-align:end;white-space:nowrap;">
                                        <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="card-link" style="margin-inline-end:0.65rem;">Inspect</a>
                                        <button
                                            type="button"
                                            class="btn-danger-ghost"
                                            data-delete-inquiry
                                            data-delete-url="{{ route('admin.inquiries.destroy', $inquiry) }}"
                                            data-delete-label="{{ $inquiry->reference_code }} ({{ $inquiry->company_name }})"
                                        >
                                            Remove
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div style="display:grid;gap:1.35rem;">
                @foreach($inquiries as $inquiry)
                    <article class="ops-inquiry-card is-status-{{ $inquiry->status }}">
                        <div class="ops-card-header">
                            <div>
                                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:0.6rem;">
                                    <input type="checkbox" name="ids[]" value="{{ $inquiry->id }}" form="bulk-inquiry-form" data-bulk-checkbox aria-label="Select {{ $inquiry->reference_code }}">
                                    <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="ops-ref-pill" style="text-decoration:none;">
                                        {{ $inquiry->reference_code }}
                                    </a>
                                    <span style="font-size:0.83rem;color:var(--text-muted);font-weight:600;">
                                        Submitted {{ $inquiry->created_at?->diffForHumans() ?? 'recently' }}
                                        @if($inquiry->created_at)
                                            ({{ $inquiry->created_at->format('d M Y, h:i A') }})
                                        @endif
                                    </span>
                                </div>
                                <h2 class="ops-company-title">
                                    <a href="{{ route('admin.inquiries.show', $inquiry) }}" style="color:inherit;text-decoration:none;">
                                        {{ $inquiry->company_name }}
                                    </a>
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
                            <div style="display:flex;flex-wrap:wrap;gap:0.75rem;align-items:center;">
                                <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="card-link">Inspect Details</a>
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
    @endif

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
