@extends('layouts.admin')

@section('title', 'Services Catalog | ' . config('company.short_name'))
@section('page_title', 'Services Catalog Management')
@section('page_subtitle', 'Manage service verticals, SLA highlights, response times, and homepage featured status')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.75rem;margin-block-end:1.25rem;">
        <div class="admin-cell-sub" style="font-size:0.9rem;">
            Showing <strong>{{ $services->count() }}</strong> service verticals
        </div>
        <a href="{{ route('admin.services.create') }}" class="btn btn-navy admin-btn-sm">+ Add Service Vertical</a>
    </div>

    <div class="admin-panel-card" style="padding:0;overflow:hidden;">
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width:70px;">Order</th>
                        <th>Service Vertical</th>
                        <th>Category</th>
                        <th>Response SLA</th>
                        <th>Featured</th>
                        <th style="text-align:end;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $service)
                        <tr>
                            <td><span class="ops-ref-pill">{{ str_pad((string) $service->order_number, 2, '0', STR_PAD_LEFT) }}</span></td>
                            <td>
                                <strong>{{ $service->title }}</strong><br>
                                <span class="admin-cell-sub">{{ $service->tagline }}</span>
                            </td>
                            <td><span class="ops-service-chip">{{ $service->category }}</span></td>
                            <td>{{ $service->response_time }}</td>
                            <td>
                                <form action="{{ route('admin.services.toggle-featured', $service) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="status-badge {{ $service->is_featured ? 'status-quoted' : 'status-new' }}" style="border:0;cursor:pointer;">
                                        {{ $service->is_featured ? 'Featured' : 'Standard' }}
                                    </button>
                                </form>
                            </td>
                            <td style="text-align:end;white-space:nowrap;">
                                <a href="{{ route('services.show', $service->slug) }}" target="_blank" rel="noopener" class="card-link" style="margin-inline-end:0.65rem;">View Live</a>
                                <a href="{{ route('admin.services.edit', $service) }}" class="card-link" style="margin-inline-end:0.65rem;">Edit</a>
                                <form action="{{ route('admin.services.destroy', $service) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete {{ addslashes($service->title) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger-ghost">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:2.5rem;color:var(--text-secondary);">
                                No service verticals found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

