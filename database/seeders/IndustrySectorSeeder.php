<?php

namespace Database\Seeders;

use App\Models\IndustrySector;
use Illuminate\Database\Seeder;

class IndustrySectorSeeder extends Seeder
{
    public function run(): void
    {
        $sectors = [
            [
                'slug' => 'corporate-it-parks',
                'name' => 'Corporate Offices & IT Parks',
                'summary' => 'Grade-A workspace hospitality, 24/7 MEP uptime, front-desk concierge, and executive pantry operations for high-density business hubs.',
                'key_challenges' => ['Peak-hour lobby & cafeteria load', 'Continuous HVAC & UPS reliability', 'Multi-tenant SLA accountability'],
                'recommended_services' => ['Integrated Facility Management', 'Front Office Management', 'Technical Maintenance', 'Pantry & Cafeteria Management'],
                'sort_order' => 1,
            ],
            [
                'slug' => 'residential-townships',
                'name' => 'Residential Townships & Condominiums',
                'summary' => 'Secure gated-community living with manicured greens, disciplined common-area housekeeping, DG/STP upkeep, and clubhouse deep cleaning.',
                'key_challenges' => ['24/7 perimeter & visitor control', 'STP/WTP & DG power continuity', 'High-acreage horticulture upkeep'],
                'recommended_services' => ['Security Services', 'Housekeeping Services', 'Horticulture & Landscaping', 'Technical Maintenance'],
                'sort_order' => 2,
            ],
            [
                'slug' => 'industrial-warehousing',
                'name' => 'Manufacturing & Logistics Parks',
                'summary' => 'Audit-ready statutory manpower, material gate security, industrial floor scrubbing, and utility maintenance across Manesar, Bhiwadi & NCR.',
                'key_challenges' => ['Strict statutory PF/ESIC compliance', 'Shift-change workforce scaling', 'Material gate-pass & safety audits'],
                'recommended_services' => ['Manpower Solutions', 'Security Services', 'Deep Cleaning Services', 'Technical Maintenance'],
                'sort_order' => 3,
            ],
            [
                'slug' => 'healthcare-education',
                'name' => 'Healthcare & Educational Campuses',
                'summary' => 'Infection-conscious sanitization, quiet campus groundskeeping, compliant support staffing, and reliable building utilities.',
                'key_challenges' => ['Zero cross-contamination cleaning', 'Strict access & student/patient safety', 'Uninterrupted power & water'],
                'recommended_services' => ['Housekeeping Services', 'Deep Cleaning Services', 'Security Services', 'Horticulture & Landscaping'],
                'sort_order' => 4,
            ],
        ];

        foreach ($sectors as $sector) {
            IndustrySector::updateOrCreate(
                ['slug' => $sector['slug']],
                $sector
            );
        }
    }
}
