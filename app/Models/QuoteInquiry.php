<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteInquiry extends Model
{
    public const STATUSES = [
        'new' => 'New Inquiry',
        'reviewed' => 'Under Review',
        'site_visit_scheduled' => 'Site Visit Scheduled',
        'quoted' => 'Proposal Sent',
    ];

    public const LEADS = [
        'Mrs. Preeti Bhuker (Director)',
        'Mr. Sunil Gahlot (Director)',
        'Field Operations Lead',
    ];

    protected $fillable = [
        'reference_code',
        'full_name',
        'company_name',
        'email',
        'phone',
        'city',
        'facility_type',
        'area_sqft',
        'selected_services',
        'timeline',
        'message',
        'status',
        'assigned_lead',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'selected_services' => 'array',
        ];
    }
}
