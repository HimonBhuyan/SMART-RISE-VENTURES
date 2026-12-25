<?php

namespace Tests\Feature;

use App\Models\QuoteInquiry;
use App\Models\Service;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SrvWebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_homepage_showcases_all_nine_services_and_corporate_identity(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('SMART RISE VENTURES')
            ->assertSee('U43303HR2026PTC147202')
            ->assertSee('Soft Service Audit')
            ->assertSee('Integrated Facility Management')
            ->assertSee('Housekeeping Services')
            ->assertSee('Security Services')
            ->assertSee('Technical Maintenance')
            ->assertSee('Pantry &amp; Cafeteria Management', false)
            ->assertSee('Front Office Management')
            ->assertSee('Deep Cleaning Services')
            ->assertSee('Horticulture &amp; Landscaping', false)
            ->assertSee('Manpower Solutions');
    }

    public function test_every_seeded_service_detail_page_renders(): void
    {
        $services = Service::orderBy('order_number')->get();
        $this->assertCount(9, $services);

        foreach ($services as $service) {
            $this->get(route('services.show', $service->slug))
                ->assertOk()
                ->assertSee($service->title);
        }
    }

    public function test_services_catalogue_filters_by_query_and_category(): void
    {
        $this->get(route('services.index', ['q' => 'HVAC']))
            ->assertOk()
            ->assertSee('Showing 1 of 9 core facility services')
            ->assertSee('service=technical-maintenance')
            ->assertDontSee('service=horticulture-landscaping');

        $this->get(route('services.index', ['category' => 'Soft Services']))
            ->assertOk()
            ->assertSee('Showing 3 of 9 core facility services')
            ->assertSee('service=housekeeping-services')
            ->assertSee('service=front-office-management')
            ->assertDontSee('service=technical-maintenance');
    }

    public function test_about_page_displays_mca_registration_and_directors(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertDontSee('Ministry of Corporate Affairs (MCA) Registration Profile')
            ->assertSee('srv.facility2026@gmail.com')
            ->assertSee('Delhi-NCR, Northern India')
            ->assertSee('Mrs. Preeti Bhuker')
            ->assertSee('9738888838')
            ->assertSee('Mr. Sunil Gahlot')
            ->assertSee('8178408753');
    }

    public function test_quote_inquiry_submission_validates_and_persists(): void
    {
        $invalid = $this->post(route('quote.store'), [
            'full_name' => 'A',
        ]);
        $invalid->assertSessionHasErrors(['full_name', 'company_name', 'email', 'phone', 'selected_services']);

        $response = $this->post(route('quote.store'), [
            'full_name' => 'Vikram Deshmukh',
            'company_name' => 'CyberHub Corporate Suites',
            'email' => 'vikram@cyberhub.example',
            'phone' => '+91 98100 55432',
            'city' => 'Gurugram, Haryana',
            'facility_type' => 'Corporate Office / IT Park',
            'area_sqft' => '75,000 sq. ft.',
            'selected_services' => ['Integrated Facility Management', 'Security Services'],
            'timeline' => 'Within 30 days',
            'message' => 'Need 24/7 security and daytime housekeeping.',
        ]);

        $inquiry = QuoteInquiry::where('email', 'vikram@cyberhub.example')->first();
        $this->assertNotNull($inquiry);
        $response->assertRedirect(route('contact.confirmation', ['referenceCode' => $inquiry->reference_code]));

        $this->get(route('contact.confirmation', ['referenceCode' => $inquiry->reference_code]))
            ->assertOk()
            ->assertSee($inquiry->reference_code)
            ->assertSee('CyberHub Corporate Suites');
    }

    public function test_admin_portal_authenticates_and_updates_inquiry_status(): void
    {
        $this->get(route('admin.inquiries.index'))
            ->assertRedirect(route('admin.login'));

        $this->post(route('admin.login.submit'), ['passcode' => 'SRV@2026'])
            ->assertRedirect(route('admin.inquiries.index'));

        $inquiry = QuoteInquiry::firstOrFail();

        $this->patch(route('admin.inquiries.update', $inquiry), [
            'status' => 'quoted',
            'assigned_lead' => 'Mr. Sunil Gahlot (Director)',
            'admin_notes' => 'Commercial BOQ emailed.',
        ])->assertRedirect();

        $this->assertSame('quoted', $inquiry->fresh()->status);
        $this->assertSame('Mr. Sunil Gahlot (Director)', $inquiry->fresh()->assigned_lead);
        $this->assertSame('Commercial BOQ emailed.', $inquiry->fresh()->admin_notes);

        $this->get(route('admin.inquiries.index', ['q' => 'Aravalli']))
            ->assertOk()
            ->assertSee('Aravalli Tech Park Estates');

        $csvResponse = $this->get(route('admin.inquiries.export'));
        $csvResponse->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csvResponse->headers->get('content-type'));

        $this->delete(route('admin.inquiries.destroy', $inquiry))
            ->assertRedirect();
        $this->assertDatabaseMissing('quote_inquiries', ['id' => $inquiry->id]);
    }

    public function test_landing_and_page_loaders_render_on_expected_routes(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('id="landing-loader"', false)
            ->assertSee('id="page-loader"', false);

        $this->get(route('services.index'))
            ->assertOk()
            ->assertDontSee('id="landing-loader"', false)
            ->assertSee('id="page-loader"', false);
    }
}
