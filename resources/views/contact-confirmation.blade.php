@extends('layouts.app')

@section('title', 'Inquiry Confirmed (' . $inquiry->reference_code . ') | ' . config('company.short_name'))
@section('robots', 'noindex, nofollow')

@section('content')
    <section class="section">
        <div class="container" style="max-inline-size:52rem;">
            <div class="form-card">
                <div class="alert-banner alert-success" role="status">
                    <span role="img" aria-label="Success">&#9989;</span>
                    <div>
                        <strong>Site Survey Request Confirmed</strong>
                        <p style="margin-block-start:0.25rem;font-size:0.94rem;">
                            Thank you, {{ $inquiry->full_name }}. Your facility inquiry has been logged in our operations queue.
                        </p>
                    </div>
                </div>

                <h1 style="font-size:clamp(1.5rem, 1.2rem + 1.2vw, 2.1rem);margin-block-end:0.5rem;">
                    Reference Code: <span style="color:var(--royal-700);">{{ $inquiry->reference_code }}</span>
                </h1>
                <p style="color:var(--text-secondary);margin-block-end:1.5rem;">
                    Our Gurugram coordination desk will reach out to <strong>{{ $inquiry->email }}</strong> or <strong>{{ $inquiry->phone }}</strong> within one business day.
                </p>

                <div class="table-wrap" style="margin-block-end:1.75rem;">
                    <table class="data-table">
                        <caption>Submitted Inquiry Summary</caption>
                        <tbody>
                            <tr>
                                <th scope="row">Organization</th>
                                <td>{{ $inquiry->company_name }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Facility Type &amp; Location</th>
                                <td>{{ $inquiry->facility_type }} &middot; {{ $inquiry->city }}</td>
                            </tr>
                            @if($inquiry->area_sqft)
                                <tr>
                                    <th scope="row">Approximate Scale</th>
                                    <td>{{ $inquiry->area_sqft }}</td>
                                </tr>
                            @endif
                            <tr>
                                <th scope="row">Mobilization Timeline</th>
                                <td>{{ $inquiry->timeline }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Requested Services ({{ count($inquiry->selected_services) }})</th>
                                <td>{{ implode(', ', $inquiry->selected_services) }}</td>
                            </tr>
                            @if($inquiry->message)
                                <tr>
                                    <th scope="row">Notes</th>
                                    <td>{{ $inquiry->message }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <div style="display:flex;flex-wrap:wrap;gap:0.85rem;">
                    <a class="btn btn-navy" href="{{ route('home') }}">Return to Homepage</a>
                    <a class="btn btn-outline-dark" href="{{ route('services.index') }}">Explore All Services</a>
                </div>
            </div>
        </div>
    </section>
@endsection
