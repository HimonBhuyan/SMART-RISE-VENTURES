<?php

namespace Database\Seeders;

use App\Models\QuoteInquiry;
use Illuminate\Database\Seeder;

class QuoteInquirySeeder extends Seeder
{
    public function run(): void
    {
        $inquiries = [
            [
                'reference_code' => 'SRV-2026-1001',
                'full_name' => 'Rajeshwari Verma',
                'company_name' => 'Aravalli Tech Park Estates',
                'email' => 'r.verma@aravallitechpark.example',
                'phone' => '+91 98110 44210',
                'city' => 'Gurugram, Haryana',
                'facility_type' => 'Commercial IT Park',
                'area_sqft' => '1,80,000 sq. ft.',
                'selected_services' => ['Integrated Facility Management', 'Technical Maintenance', 'Security Services'],
                'timeline' => 'Immediate (Within 15 days)',
                'message' => 'Looking for a single-window IFM partner for our Tower B operations on Sohna Road including BMS operators and night-shift guarding.',
                'status' => 'site_visit_scheduled',
                'assigned_lead' => 'Mrs. Preeti Bhuker (Director)',
                'admin_notes' => 'Site survey scheduled with Operations Lead for Thursday 11:00 AM.',
            ],
            [
                'reference_code' => 'SRV-2026-1002',
                'full_name' => 'Ankur Malhotra',
                'company_name' => 'Crestview Residences RWA',
                'email' => 'ankur.m@crestviewrwa.example',
                'phone' => '+91 98712 33908',
                'city' => 'Badshahpur, Gurugram',
                'facility_type' => 'Residential Township',
                'area_sqft' => '4,20,000 sq. ft.',
                'selected_services' => ['Housekeeping Services', 'Horticulture & Landscaping', 'Deep Cleaning Services'],
                'timeline' => 'Within 30 days',
                'message' => 'Need monthly AMC proposal for 18 housekeeping associates, clubhouse pre-festive deep cleaning, and 4-acre lawn maintenance.',
                'status' => 'reviewed',
                'assigned_lead' => 'Mr. Sunil Gahlot (Director)',
                'admin_notes' => 'BOQ prepared for horticulture + housekeeping shift matrix.',
            ],
        ];

        foreach ($inquiries as $inquiry) {
            QuoteInquiry::updateOrCreate(
                ['reference_code' => $inquiry['reference_code']],
                $inquiry
            );
        }
    }
}
