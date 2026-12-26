<?php

namespace Database\Seeders;

use App\Models\ClientReview;
use Illuminate\Database\Seeder;

class ClientReviewSeeder extends Seeder
{
    public function run(): void
    {
        if (ClientReview::count() > 0) {
            return;
        }

        $reviews = [
            [
                'reviewer_name' => 'Rajeshwari Verma',
                'company_or_role' => 'Facility Head, Aravalli Tech Park Estates',
                'service_used' => 'Integrated Facility Management',
                'rating' => 5,
                'comment' => 'SRV took over our Tower B IFM operations seamlessly. Their monthly EPF/ESIC compliance pack and daily BMS checklists have made our internal audits completely stress-free.',
                'is_approved' => true,
            ],
            [
                'reviewer_name' => 'Ankur Malhotra',
                'company_or_role' => 'President, Crestview Residences RWA',
                'service_used' => 'Housekeeping Services',
                'rating' => 5,
                'comment' => 'Disciplined housekeeping associates, spotless clubhouse deep cleaning, and responsive field supervision. Our residents noticed the improvement within the first week.',
                'is_approved' => true,
            ],
            [
                'reviewer_name' => 'Vikramaditya Nair',
                'company_or_role' => 'Admin Manager, Meridian Logistics Hub',
                'service_used' => 'Security Services',
                'rating' => 5,
                'comment' => 'Every guard deployed at our Manesar warehouse came with complete KYC and police verification dossiers. Gate control and night-shift vigilance have been rock solid.',
                'is_approved' => true,
            ],
        ];

        foreach ($reviews as $review) {
            ClientReview::create($review);
        }
    }
}
