@extends('layouts.admin')

@section('title', $inquiry->reference_code . ' | ' . config('company.short_name'))
@section('page_title', $inquiry->company_name)
@section('page_subtitle', 'Inquiry ' . $inquiry->reference_code . ' · Submitted ' . ($inquiry->created_at?->format('d M Y, h:i A') ?? 'recently'))

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.75rem;margin-block-end:1.25rem;">
        <a href="{{ route('admin.inquiries.index') }}" class="btn btn-outline-dark admin-btn-sm">&larr; Back to Pipeline</a>
        <div style="display:flex;gap:0.65rem;flex-wrap:wrap;align-items:center;">
            <a
                href="mailto:{{ $inquiry->email }}?subject={{ rawurlencode('SRV Facility Management Proposal — ' . $inquiry->reference_code) }}"
                class="btn btn-primary admin-btn-sm"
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
                Remove Inquiry
            </button>
        </div>
    </div>

    <div class="admin-detail-grid">
        <section class="admin-panel-card">
            <div class="admin-panel-header">
                <div style="display:flex;align-items:center;gap:0.65rem;flex-wrap:wrap;">
                    <span class="ops-ref-pill">{{ $inquiry->reference_code }}</span>
                    <span class="status-badge status-{{ $inquiry->status }}">{{ $statuses[$inquiry->status] ?? $inquiry->status }}</span>
                </div>
                <span class="admin-cell-sub">Updated {{ $inquiry->updated_at?->diffForHumans() ?? 'just now' }}</span>
            </div>

            <dl class="ops-meta-grid" style="margin-block-start:1rem;">
                <div class="ops-meta-item">
                    <dt>Contact Person</dt>
                    <dd>{{ $inquiry->full_name }}</dd>
                </div>
                <div class="ops-meta-item">
                    <dt>Company / Organization</dt>
                    <dd>{{ $inquiry->company_name }}</dd>
                </div>
                <div class="ops-meta-item">
                    <dt>Email Address</dt>
                    <dd><a href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a></dd>
                </div>
                <div class="ops-meta-item">
                    <dt>Phone Number</dt>
                    <dd><a href="tel:{{ preg_replace('/[^0-9+]/', '', $inquiry->phone) }}">{{ $inquiry->phone }}</a></dd>
                </div>
                <div class="ops-meta-item">
                    <dt>Facility Type</dt>
                    <dd>{{ $inquiry->facility_type }}</dd>
                </div>
                <div class="ops-meta-item">
                    <dt>City / Location</dt>
                    <dd>{{ $inquiry->city }}</dd>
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

            <div style="margin-block-start:1.35rem;">
                <h3 style="font-size:0.9rem;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-muted);margin-block-end:0.6rem;">
                    Requested Service Verticals
                </h3>
                <div class="ops-service-chips">
                    @foreach($inquiry->selected_services ?? [] as $svcName)
                        <span class="ops-service-chip">{{ $svcName }}</span>
                    @endforeach
                </div>
            </div>

            <div class="ops-brief-box" style="margin-block-start:1.35rem;">
                <strong style="color:var(--navy-950);">Client Scope &amp; Brief:</strong><br>
                {{ $inquiry->message ?: 'No additional notes provided by the client.' }}
            </div>
        </section>

        <section class="admin-panel-card">
            <div class="admin-panel-header">
                <h2>Workflow &amp; Operations Update</h2>
            </div>

            <form action="{{ route('admin.inquiries.update', $inquiry) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="field">
                    <label for="detail-status">Workflow Stage</label>
                    <select id="detail-status" name="status">
                        @foreach($statuses as $key => $label)
                            <option value="{{ $key }}" @selected($inquiry->status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="detail-lead">Assigned Operations Lead</label>
                    <select id="detail-lead" name="assigned_lead">
                        <option value="">Unassigned</option>
                        @foreach($leads as $lead)
                            <option value="{{ $lead }}" @selected($inquiry->assigned_lead === $lead)>{{ $lead }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="detail-notes">Internal Operations &amp; BOQ Notes</label>
                    <textarea id="detail-notes" name="admin_notes" rows="5" placeholder="Record site walkthrough findings, manpower count, BOQ status, or client follow-up...">{{ $inquiry->admin_notes }}</textarea>
                </div>

                <button type="submit" class="btn btn-navy" style="inline-size:100%;">Save Operations Update</button>
            </form>
        </section>
    </div>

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

