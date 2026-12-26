@extends('layouts.admin')

@section('title', 'Client Reviews | ' . config('company.short_name'))
@section('page_title', 'Client Reviews Moderation')
@section('page_subtitle', 'Approve, hide, or remove customer testimonials submitted from the homepage')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.75rem;margin-block-end:1.25rem;">
        <div class="admin-cell-sub" style="font-size:0.9rem;">
            <strong>{{ $approvedCount }}</strong> published &middot; <strong>{{ $hiddenCount }}</strong> pending / hidden
        </div>
        <a href="{{ route('home') }}#client-reviews" target="_blank" rel="noopener" class="btn btn-outline-dark admin-btn-sm">View on Homepage &rarr;</a>
    </div>

    <div class="admin-panel-card" style="padding:0;overflow:hidden;">
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Reviewer</th>
                        <th>Rating</th>
                        <th>Service</th>
                        <th>Comment</th>
                        <th>Status</th>
                        <th style="text-align:end;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $review)
                        <tr>
                            <td>
                                <strong>{{ $review->reviewer_name }}</strong><br>
                                <span class="admin-cell-sub">{{ $review->company_or_role ?: 'Client' }}</span>
                            </td>
                            <td style="white-space:nowrap;color:var(--gold-500);font-weight:800;">
                                {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', max(0, 5 - $review->rating)) }}
                            </td>
                            <td>{{ $review->service_used ?: 'General' }}</td>
                            <td style="max-inline-size:360px;">{{ \Illuminate\Support\Str::limit($review->comment, 140) }}</td>
                            <td>
                                <form action="{{ route('admin.reviews.toggle', $review) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="status-badge {{ $review->is_approved ? 'status-quoted' : 'status-new' }}" style="border:0;cursor:pointer;">
                                        {{ $review->is_approved ? 'Published (Click to Hide)' : 'Pending (Click to Approve)' }}
                                    </button>
                                </form>
                            </td>
                            <td style="text-align:end;white-space:nowrap;">
                                <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete review by {{ addslashes($review->reviewer_name) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger-ghost">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:2.5rem;color:var(--text-secondary);">
                                No client reviews yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
