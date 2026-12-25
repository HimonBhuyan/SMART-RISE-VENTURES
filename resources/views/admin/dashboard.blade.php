@extends('layouts.admin')

@section('title', 'Operations Dashboard | ' . config('company.short_name'))
@section('page_title', 'Operations Dashboard')
@section('page_subtitle', 'Executive pipeline overview, service demand & field leadership workload')

@section('content')
    <div class="admin-stat-grid">
        <a href="{{ route('admin.inquiries.index') }}" class="admin-stat-card">
            <div class="admin-stat-label">Total Inquiries</div>
            <div class="admin-stat-value">{{ $totalInquiries }}</div>
            <div class="admin-stat-meta">Active RFP pipeline</div>
        </a>

        <a href="{{ route('admin.inquiries.index', ['status' => 'new']) }}" class="admin-stat-card is-accent-amber">
            <div class="admin-stat-label">Action Required (New)</div>
            <div class="admin-stat-value">{{ $stageCounts['new'] ?? 0 }}</div>
            <div class="admin-stat-meta">Awaiting initial review</div>
        </a>

        <a href="{{ route('admin.inquiries.index', ['status' => 'site_visit_scheduled']) }}" class="admin-stat-card is-accent-blue">
            <div class="admin-stat-label">Site Visits Scheduled</div>
            <div class="admin-stat-value">{{ $stageCounts['site_visit_scheduled'] ?? 0 }}</div>
            <div class="admin-stat-meta">Field surveys queued</div>
        </a>

        <a href="{{ route('admin.inquiries.index', ['status' => 'quoted']) }}" class="admin-stat-card is-accent-green">
            <div class="admin-stat-label">Proposals Sent</div>
            <div class="admin-stat-value">{{ $stageCounts['quoted'] ?? 0 }}</div>
            <div class="admin-stat-meta">{{ $conversionRate }}% quote conversion</div>
        </a>

        <a href="{{ route('admin.services.index') }}" class="admin-stat-card">
            <div class="admin-stat-label">Service Verticals</div>
            <div class="admin-stat-value">{{ $servicesCount }}</div>
            <div class="admin-stat-meta">{{ $featuredServicesCount }} featured on home</div>
        </a>

        <a href="{{ route('admin.sectors.index') }}" class="admin-stat-card">
            <div class="admin-stat-label">Industry Sectors</div>
            <div class="admin-stat-value">{{ $sectorsCount }}</div>
            <div class="admin-stat-meta">Configured client verticals</div>
        </a>
    </div>

    <div class="admin-dashboard-grid">
        <section class="admin-panel-card">
            <div class="admin-panel-header">
                <h2>Pipeline Stage Breakdown</h2>
                <a href="{{ route('admin.inquiries.index') }}" class="card-link">Open Pipeline &rarr;</a>
            </div>
            <div class="admin-bar-list">
                @foreach($statuses as $key => $label)
                    @php
                        $count = $stageCounts[$key] ?? 0;
                        $pct = $totalInquiries > 0 ? round(($count / $totalInquiries) * 100) : 0;
                    @endphp
                    <div class="admin-bar-item">
                        <div class="admin-bar-head">
                            <span class="status-badge status-{{ $key }}">{{ $label }}</span>
                            <strong>{{ $count }} ({{ $pct }}%)</strong>
                        </div>
                        <div class="admin-progress-track">
                            <div class="admin-progress-fill is-{{ $key }}" style="width: {{ $pct }}%;"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="admin-panel-card">
            <div class="admin-panel-header">
                <h2>Top Requested Services</h2>
                <a href="{{ route('admin.services.index') }}" class="card-link">Manage Services &rarr;</a>
            </div>
            @if($serviceDemand->isEmpty())
                <p class="admin-empty-muted">No service demand data yet.</p>
            @else
                @php $maxDemand = max(1, (int) $serviceDemand->max()); @endphp
                <div class="admin-bar-list">
                    @foreach($serviceDemand as $serviceName => $demandCount)
                        @php $pct = round(($demandCount / $maxDemand) * 100); @endphp
                        <div class="admin-bar-item">
                            <div class="admin-bar-head">
                                <span>{{ $serviceName }}</span>
                                <strong>{{ $demandCount }} {{ $demandCount === 1 ? 'RFP' : 'RFPs' }}</strong>
                            </div>
                            <div class="admin-progress-track">
                                <div class="admin-progress-fill is-gold" style="width: {{ $pct }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="admin-panel-card">
            <div class="admin-panel-header">
                <h2>Lead Workload Distribution</h2>
                <a href="{{ route('admin.settings') }}" class="card-link">Roster &rarr;</a>
            </div>
            <div class="admin-lead-list">
                @foreach($leadWorkload as $leadName => $leadCount)
                    <a
                        href="{{ route('admin.inquiries.index', ['lead' => $leadName === 'Unassigned' ? 'unassigned' : $leadName]) }}"
                        class="admin-lead-row"
                    >
                        <span>{{ $leadName }}</span>
                        <span class="admin-lead-count">{{ $leadCount }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    </div>

    <section class="admin-panel-card" style="margin-block-start:1.5rem;">
        <div class="admin-panel-header">
            <h2>Recent Client Inquiries</h2>
            <div style="display:flex;gap:0.75rem;align-items:center;">
                <a href="{{ route('admin.inquiries.export') }}" class="btn btn-outline-dark admin-btn-sm">Export CSV</a>
                <a href="{{ route('admin.inquiries.index') }}" class="btn btn-navy admin-btn-sm">View All Inquiries</a>
            </div>
        </div>

        @if($recentInquiries->isEmpty())
            <p class="admin-empty-muted">No inquiries logged yet. Use "+ Log Inquiry" to create one.</p>
        @else
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Company &amp; Contact</th>
                            <th>Facility &amp; City</th>
                            <th>Lead</th>
                            <th>Stage</th>
                            <th>Submitted</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentInquiries as $inq)
                            <tr>
                                <td><span class="ops-ref-pill">{{ $inq->reference_code }}</span></td>
                                <td>
                                    <strong>{{ $inq->company_name }}</strong><br>
                                    <span class="admin-cell-sub">{{ $inq->full_name }} &middot; {{ $inq->email }}</span>
                                </td>
                                <td>
                                    {{ $inq->facility_type }}<br>
                                    <span class="admin-cell-sub">{{ $inq->city }}</span>
                                </td>
                                <td>{{ $inq->assigned_lead ?: 'Unassigned' }}</td>
                                <td>
                                    <span class="status-badge status-{{ $inq->status }}">
                                        {{ $statuses[$inq->status] ?? $inq->status }}
                                    </span>
                                </td>
                                <td class="admin-cell-sub">{{ $inq->created_at?->diffForHumans() ?? 'recently' }}</td>
                                <td style="text-align:end;">
                                    <a href="{{ route('admin.inquiries.show', $inq) }}" class="card-link">Inspect &rarr;</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection

