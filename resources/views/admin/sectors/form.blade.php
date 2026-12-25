@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit ' . $sector->name : 'Add Sector') . ' | ' . config('company.short_name'))
@section('page_title', $isEdit ? 'Edit Sector: ' . $sector->name : 'Add Industry Sector')
@section('page_subtitle', 'Define sector summary, operational challenges, and recommended SRV service verticals')

@section('content')
    <div style="margin-block-end:1.25rem;">
        <a href="{{ route('admin.sectors.index') }}" class="btn btn-outline-dark admin-btn-sm">&larr; Back to Sectors</a>
    </div>

    <form
        action="{{ $isEdit ? route('admin.sectors.update', $sector) : route('admin.sectors.store') }}"
        method="POST"
        class="admin-panel-card"
    >
        @csrf
        @if($isEdit)
            @method('PATCH')
        @endif

        <div class="form-grid-2">
            <div class="field">
                <label for="name">Sector Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $sector->name) }}" required>
            </div>
            <div class="field">
                <label for="slug">Slug (optional — auto-generated if blank)</label>
                <input type="text" id="slug" name="slug" value="{{ old('slug', $sector->slug) }}">
            </div>
        </div>

        <div class="field" style="max-inline-size:220px;">
            <label for="sort_order">Sort Order *</label>
            <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $sector->sort_order) }}" min="1" required>
        </div>

        <div class="field">
            <label for="summary">Sector Summary *</label>
            <textarea id="summary" name="summary" rows="3" required>{{ old('summary', $sector->summary) }}</textarea>
        </div>

        <div class="field">
            <label for="key_challenges_text">Key Operational Challenges (one per line)</label>
            <textarea id="key_challenges_text" name="key_challenges_text" rows="4">{{ old('key_challenges_text', implode("\n", $sector->key_challenges ?? [])) }}</textarea>
        </div>

        <div class="field">
            <label>Recommended Services</label>
            <div class="checkbox-grid">
                @foreach($services as $svc)
                    <label class="checkbox-card">
                        <input
                            type="checkbox"
                            name="recommended_services[]"
                            value="{{ $svc->title }}"
                            @checked(in_array($svc->title, old('recommended_services', $sector->recommended_services ?? []), true))
                        >
                        <span>{{ $svc->title }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:0.75rem;">
            <a href="{{ route('admin.sectors.index') }}" class="btn btn-outline-dark">Cancel</a>
            <button type="submit" class="btn btn-navy">{{ $isEdit ? 'Save Sector Changes' : 'Create Sector' }}</button>
        </div>
    </form>
@endsection

