@extends('layouts.admin')

@section('title', 'Industry Sectors | ' . config('company.short_name'))
@section('page_title', 'Industry Sectors')
@section('page_subtitle', 'Configure client industry verticals, key operational challenges, and recommended services')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.75rem;margin-block-end:1.25rem;">
        <div class="admin-cell-sub" style="font-size:0.9rem;">
            Showing <strong>{{ $sectors->count() }}</strong> industry sectors
        </div>
        <a href="{{ route('admin.sectors.create') }}" class="btn btn-navy admin-btn-sm">+ Add Industry Sector</a>
    </div>

    <div class="admin-panel-card" style="padding:0;overflow:hidden;">
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width:70px;">Order</th>
                        <th>Sector Name</th>
                        <th>Key Challenges</th>
                        <th>Recommended Services</th>
                        <th style="text-align:end;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sectors as $sector)
                        <tr>
                            <td><span class="ops-ref-pill">{{ str_pad((string) $sector->sort_order, 2, '0', STR_PAD_LEFT) }}</span></td>
                            <td>
                                <strong>{{ $sector->name }}</strong><br>
                                <span class="admin-cell-sub">{{ \Illuminate\Support\Str::limit($sector->summary, 90) }}</span>
                            </td>
                            <td>{{ count($sector->key_challenges ?? []) }} items</td>
                            <td>
                                <div class="ops-service-chips" style="margin-block:0;">
                                    @foreach($sector->recommended_services ?? [] as $svc)
                                        <span class="ops-service-chip">{{ $svc }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td style="text-align:end;white-space:nowrap;">
                                <a href="{{ route('admin.sectors.edit', $sector) }}" class="card-link" style="margin-inline-end:0.65rem;">Edit</a>
                                <form action="{{ route('admin.sectors.destroy', $sector) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete {{ addslashes($sector->name) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger-ghost">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;padding:2.5rem;color:var(--text-secondary);">
                                No industry sectors configured.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

