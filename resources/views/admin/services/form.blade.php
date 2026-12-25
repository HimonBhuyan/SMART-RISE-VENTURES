@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit ' . $service->title : 'Add Service') . ' | ' . config('company.short_name'))
@section('page_title', $isEdit ? 'Edit Service: ' . $service->title : 'Add Service Vertical')
@section('page_subtitle', $isEdit ? 'Update scope items, SLA highlights, and catalog metadata' : 'Create a new facility management service vertical')

@section('content')
    <div style="margin-block-end:1.25rem;">
        <a href="{{ route('admin.services.index') }}" class="btn btn-outline-dark admin-btn-sm">&larr; Back to Services</a>
    </div>

    <form
        action="{{ $isEdit ? route('admin.services.update', $service) : route('admin.services.store') }}"
        method="POST"
        class="admin-panel-card"
    >
        @csrf
        @if($isEdit)
            @method('PATCH')
        @endif

        <div class="form-grid-2">
            <div class="field">
                <label for="title">Service Title *</label>
                <input type="text" id="title" name="title" value="{{ old('title', $service->title) }}" required>
            </div>
            <div class="field">
                <label for="slug">URL Slug (optional — auto-generated if blank)</label>
                <input type="text" id="slug" name="slug" value="{{ old('slug', $service->slug) }}" placeholder="e.g. integrated-facility-management">
            </div>
        </div>

        <div class="form-grid-2">
            <div class="field">
                <label for="category">Category *</label>
                <select id="category" name="category" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" @selected(old('category', $service->category) === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="order_number">Display Order *</label>
                <input type="number" id="order_number" name="order_number" value="{{ old('order_number', $service->order_number) }}" min="1" required>
            </div>
        </div>

        <div class="form-grid-2">
            <div class="field">
                <label for="response_time">Response SLA *</label>
                <input type="text" id="response_time" name="response_time" value="{{ old('response_time', $service->response_time) }}" placeholder="e.g. 24-Hour Mobilization" required>
            </div>
            <div class="field">
                <label for="icon_key">Icon Key</label>
                <input type="text" id="icon_key" name="icon_key" value="{{ old('icon_key', $service->icon_key ?: 'building') }}" placeholder="e.g. building, shield, wrench">
            </div>
        </div>

        <div class="field">
            <label for="tagline">Tagline *</label>
            <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $service->tagline) }}" required>
        </div>

        <div class="field">
            <label for="summary">Short Summary *</label>
            <textarea id="summary" name="summary" rows="2" required>{{ old('summary', $service->summary) }}</textarea>
        </div>

        <div class="field">
            <label for="description">Full Description *</label>
            <textarea id="description" name="description" rows="4" required>{{ old('description', $service->description) }}</textarea>
        </div>

        <div class="form-grid-2">
            <div class="field">
                <label for="scope_items_text">Scope Items (one per line)</label>
                <textarea id="scope_items_text" name="scope_items_text" rows="5" placeholder="Enter one scope deliverable per line...">{{ old('scope_items_text', implode("\n", $service->scope_items ?? [])) }}</textarea>
            </div>
            <div class="field">
                <label for="sla_highlights_text">SLA Highlights (one per line)</label>
                <textarea id="sla_highlights_text" name="sla_highlights_text" rows="5" placeholder="Enter one SLA commitment per line...">{{ old('sla_highlights_text', implode("\n", $service->sla_highlights ?? [])) }}</textarea>
            </div>
        </div>

        <div class="field">
            <label for="sectors_text">Target Sectors (one per line)</label>
            <textarea id="sectors_text" name="sectors_text" rows="3" placeholder="Corporate Offices&#10;IT Parks&#10;Residential Townships">{{ old('sectors_text', implode("\n", $service->sectors ?? [])) }}</textarea>
        </div>

        <div class="field">
            <label class="checkbox-card" style="inline-size:fit-content;">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $service->is_featured))>
                <span>Feature this service on the public homepage</span>
            </label>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:0.75rem;">
            <a href="{{ route('admin.services.index') }}" class="btn btn-outline-dark">Cancel</a>
            <button type="submit" class="btn btn-navy">{{ $isEdit ? 'Save Service Changes' : 'Create Service' }}</button>
        </div>
    </form>
@endsection

