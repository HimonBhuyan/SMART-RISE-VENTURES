<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQuoteInquiryRequest;
use App\Mail\NewQuoteInquiryMail;
use App\Models\QuoteInquiry;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function create(Request $request): View
    {
        $services = Service::query()->orderBy('order_number')->get();
        $preselectedSlug = (string) $request->query('service', '');
        $preselectedTitle = $services->firstWhere('slug', $preselectedSlug)?->title;

        return view('contact', [
            'services' => $services,
            'preselectedTitle' => $preselectedTitle,
            'facilityTypes' => [
                'Corporate Office / IT Park',
                'Commercial Tower / Business Centre',
                'Residential Township / RWA',
                'Manufacturing / Industrial Warehouse',
                'Hospital / Healthcare Campus',
                'School / University Campus',
                'Retail Mall / Hospitality Venue',
                'Other Facility',
            ],
            'timelines' => [
                'Immediate (Within 15 days)',
                'Within 30 days',
                '1 to 3 months',
                'Annual Tender / RFP Planning',
            ],
        ]);
    }

    public function store(StoreQuoteInquiryRequest $request): RedirectResponse
    {
        // Honeypot spam trap: silently pretend success without persisting bots.
        if ($request->filled('website_url')) {
            return redirect()->route('contact.create')
                ->with('status', 'Thank you. Your request has been received.');
        }

        $referenceCode = $this->generateReferenceCode();

        $inquiry = QuoteInquiry::create([
            'reference_code' => $referenceCode,
            'full_name' => $request->validated('full_name'),
            'company_name' => $request->validated('company_name'),
            'email' => $request->validated('email'),
            'phone' => $request->validated('phone'),
            'city' => $request->validated('city'),
            'facility_type' => $request->validated('facility_type'),
            'area_sqft' => $request->validated('area_sqft'),
            'selected_services' => array_values($request->validated('selected_services')),
            'timeline' => $request->validated('timeline'),
            'message' => $request->validated('message'),
            'status' => 'new',
        ]);

        try {
            $officialEmail = (string) config('company.email');
            if ($officialEmail !== '') {
                Mail::to($officialEmail)->send(new NewQuoteInquiryMail($inquiry));
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->route('contact.confirmation', ['referenceCode' => $inquiry->reference_code]);
    }

    public function confirmation(string $referenceCode): View
    {
        $inquiry = QuoteInquiry::query()
            ->where('reference_code', $referenceCode)
            ->firstOrFail();

        return view('contact-confirmation', [
            'inquiry' => $inquiry,
        ]);
    }

    private function generateReferenceCode(): string
    {
        do {
            $code = 'SRV-' . date('Y') . '-' . strtoupper(Str::random(4));
        } while (QuoteInquiry::where('reference_code', $code)->exists());

        return $code;
    }
}
