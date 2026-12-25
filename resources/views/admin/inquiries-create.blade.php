@extends('layouts.admin')

@section('title', 'Log New Inquiry | ' . config('company.short_name'))
@section('page_title', 'Log New Client Inquiry')
@section('page_subtitle', 'Record an inbound phone, email, or walk-in RFP directly into the pipeline')

@section('content')
    <div style="margin-block-end:1.25rem;">
        <a href="{{ route('admin.inquiries.index') }}" class="btn btn-outline-dark admin-btn-sm">&larr; Back to Pipeline</a>
    </div>

    <form action="{{ route('admin.inquiries.store') }}" method="POST" class="admin-panel-card">
        @csrf

        <div class="form-grid-2">
            <div class="field">
                <label for="full_name">Contact Person Name *</label>
                <input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" required>
            </div>
            <div class="field">
                <label for="company_name">Company / Organization *</label>
                <input type="text" id="company_name" name="company_name" value="{{ old('company_name') }}" required>
            </div>
        </div>

        <div class="form-grid-2">
            <div class="field">
                <label for="email">Client Email *</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="field">
                <label for="phone">Phone Number *</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required>
            </div>
        </div>

        <div class="form-grid-2">
            <div class="field">
                <label for="city">City / Location *</label>
                <input type="text" id="city" name="city" value="{{ old('city', 'Gurugram, Haryana') }}" required>
            </div>
            <div class="field">
                <label for="facility_type">Facility Type *</label>
                <select id="facility_type" name="facility_type" required>
                    @foreach($facilityTypes as $type)
                        <option value="{{ $type }}" @selected(old('facility_type') === $type)>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-grid-2">
            <div class="field">
                <label for="area_sqft">Area / Scale</label>
                <input type="text" id="area_sqft" name="area_sqft" value="{{ old('area_sqft') }}" placeholder="e.g. 1,20,000 sq. ft.">
            </div>
            <div class="field">
                <label for="timeline">Mobilization Timeline *</label>
                <select id="timeline" name="timeline" required>
                    @foreach($timelines as $tl)
                        <option value="{{ $tl }}" @selected(old('timeline') === $tl)>{{ $tl }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="field">
            <label>Requested Service Verticals *</label>
            <div class="checkbox-grid">
                @foreach($services as $svc)
                    <label class="checkbox-card">
                        <input
                            type="checkbox"
                            name="selected_services[]"
                            value="{{ $svc->title }}"
                            @checked(in_array($svc->title, old('selected_services', []), true))
                        >
                        <span>{{ $svc->title }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="form-grid-2">
            <div class="field">
                <label for="status">Initial Stage *</label>
                <select id="status" name="status" required>
                    @foreach($statuses as $key => $label)
                        <option value="{{ $key }}" @selected(old('status', 'new') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="assigned_lead">Assigned Lead</label>
                <select id="assigned_lead" name="assigned_lead">
                    <option value="">Unassigned</option>
                    @foreach($leads as $lead)
                        <option value="{{ $lead }}" @selected(old('assigned_lead') === $lead)>{{ $lead }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="field">
            <label for="message">Client Scope / Brief</label>
            <textarea id="message" name="message" rows="3" placeholder="Summary of client requirements...">{{ old('message') }}</textarea>
        </div>

        <div class="field">
            <label for="admin_notes">Internal Operations Notes</label>
            <textarea id="admin_notes" name="admin_notes" rows="2" placeholder="Walkthrough schedule, BOQ notes...">{{ old('admin_notes') }}</textarea>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:0.75rem;">
            <a href="{{ route('admin.inquiries.index') }}" class="btn btn-outline-dark">Cancel</a>
            <button type="submit" class="btn btn-navy">Create Inquiry</button>
        </div>
    </form>
@endsection

