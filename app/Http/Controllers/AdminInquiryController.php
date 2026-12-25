<?php

namespace App\Http\Controllers;

use App\Http\Middleware\EnsureAdminAuthenticated;
use App\Models\QuoteInquiry;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminInquiryController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->get(EnsureAdminAuthenticated::SESSION_KEY) === true) {
            return redirect()->route('admin.inquiries.index');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'passcode' => ['required', 'string'],
        ]);

        $expected = (string) config('company.admin_passcode', 'SRV@2026');

        if (! hash_equals($expected, $validated['passcode'])) {
            return back()
                ->withErrors(['passcode' => 'Invalid operations portal passcode.'])
                ->withInput();
        }

        $request->session()->regenerate();
        $request->session()->put(EnsureAdminAuthenticated::SESSION_KEY, true);

        return redirect()->route('admin.inquiries.index');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(EnsureAdminAuthenticated::SESSION_KEY);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function index(Request $request): View
    {
        $statusFilter = trim((string) $request->query('status', ''));
        $leadFilter = trim((string) $request->query('lead', ''));
        $searchQuery = trim((string) $request->query('q', ''));
        $sortBy = trim((string) $request->query('sort', 'latest'));
        $viewMode = $request->query('view', 'cards') === 'table' ? 'table' : 'cards';

        $inquiries = $this->filteredInquiries($statusFilter, $leadFilter, $searchQuery, $sortBy);

        $counts = [
            'all' => QuoteInquiry::count(),
            'new' => QuoteInquiry::where('status', 'new')->count(),
            'reviewed' => QuoteInquiry::where('status', 'reviewed')->count(),
            'site_visit_scheduled' => QuoteInquiry::where('status', 'site_visit_scheduled')->count(),
            'quoted' => QuoteInquiry::where('status', 'quoted')->count(),
        ];

        return view('admin.inquiries', [
            'inquiries' => $inquiries,
            'counts' => $counts,
            'statusFilter' => $statusFilter,
            'leadFilter' => $leadFilter,
            'searchQuery' => $searchQuery,
            'sortBy' => $sortBy,
            'viewMode' => $viewMode,
            'statuses' => QuoteInquiry::STATUSES,
            'leads' => QuoteInquiry::LEADS,
        ]);
    }

    public function create(): View
    {
        return view('admin.inquiries-create', [
            'services' => Service::query()->orderBy('order_number')->get(),
            'statuses' => QuoteInquiry::STATUSES,
            'leads' => QuoteInquiry::LEADS,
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

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'min:2', 'max:120'],
            'company_name' => ['required', 'string', 'min:2', 'max:160'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['required', 'string', 'min:7', 'max:30'],
            'city' => ['required', 'string', 'min:2', 'max:120'],
            'facility_type' => ['required', 'string', 'max:120'],
            'area_sqft' => ['nullable', 'string', 'max:80'],
            'selected_services' => ['required', 'array', 'min:1'],
            'selected_services.*' => ['string', 'max:120'],
            'timeline' => ['required', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:2500'],
            'status' => ['required', Rule::in(array_keys(QuoteInquiry::STATUSES))],
            'assigned_lead' => ['nullable', 'string', 'max:120'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $inquiry = QuoteInquiry::create([
            ...$validated,
            'selected_services' => array_values($validated['selected_services']),
            'reference_code' => $this->generateReferenceCode(),
        ]);

        return redirect()
            ->route('admin.inquiries.show', $inquiry)
            ->with('status', "Created inquiry {$inquiry->reference_code} for {$inquiry->company_name}.");
    }

    public function show(QuoteInquiry $inquiry): View
    {
        return view('admin.inquiries-show', [
            'inquiry' => $inquiry,
            'statuses' => QuoteInquiry::STATUSES,
            'leads' => QuoteInquiry::LEADS,
        ]);
    }

    public function update(Request $request, QuoteInquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(QuoteInquiry::STATUSES))],
            'assigned_lead' => ['nullable', 'string', 'max:120'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $inquiry->update($validated);

        return back()->with('status', "Saved updates for inquiry {$inquiry->reference_code}.");
    }

    public function bulk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:quote_inquiries,id'],
            'bulk_action' => ['required', Rule::in(['status', 'lead', 'delete'])],
            'bulk_status' => ['nullable', Rule::in(array_keys(QuoteInquiry::STATUSES))],
            'bulk_lead' => ['nullable', 'string', 'max:120'],
        ]);

        $query = QuoteInquiry::query()->whereIn('id', $validated['ids']);
        $count = $query->count();

        if ($validated['bulk_action'] === 'delete') {
            $query->delete();

            return back()->with('status', "Removed {$count} selected inquiries from the pipeline.");
        }

        if ($validated['bulk_action'] === 'status' && ! empty($validated['bulk_status'])) {
            $query->update(['status' => $validated['bulk_status']]);
            $label = QuoteInquiry::STATUSES[$validated['bulk_status']] ?? $validated['bulk_status'];

            return back()->with('status', "Updated {$count} inquiries to stage: {$label}.");
        }

        if ($validated['bulk_action'] === 'lead') {
            $lead = $validated['bulk_lead'] ?? null;
            $query->update(['assigned_lead' => $lead !== '' ? $lead : null]);

            return back()->with('status', "Updated lead assignment for {$count} inquiries.");
        }

        return back()->with('status', 'No bulk changes were applied.');
    }

    public function destroy(QuoteInquiry $inquiry): RedirectResponse
    {
        $ref = $inquiry->reference_code;
        $inquiry->delete();

        return redirect()
            ->route('admin.inquiries.index')
            ->with('status', "Removed inquiry {$ref} from the queue.");
    }

    public function export(Request $request): StreamedResponse
    {
        $statusFilter = trim((string) $request->query('status', ''));
        $leadFilter = trim((string) $request->query('lead', ''));
        $searchQuery = trim((string) $request->query('q', ''));
        $sortBy = trim((string) $request->query('sort', 'latest'));

        $inquiries = $this->filteredInquiries($statusFilter, $leadFilter, $searchQuery, $sortBy);

        $filename = 'srv-inquiries-' . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($inquiries): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Reference Code',
                'Company Name',
                'Contact Person',
                'Email',
                'Phone',
                'City',
                'Facility Type',
                'Area / Scale',
                'Requested Services',
                'Timeline',
                'Status',
                'Assigned Lead',
                'Client Message',
                'Operations Notes',
                'Submitted At',
            ]);

            foreach ($inquiries as $inq) {
                fputcsv($handle, [
                    $inq->reference_code,
                    $inq->company_name,
                    $inq->full_name,
                    $inq->email,
                    $inq->phone,
                    $inq->city,
                    $inq->facility_type,
                    $inq->area_sqft ?? '',
                    implode('; ', $inq->selected_services ?? []),
                    $inq->timeline,
                    QuoteInquiry::STATUSES[$inq->status] ?? $inq->status,
                    $inq->assigned_lead ?? 'Unassigned',
                    $inq->message ?? '',
                    $inq->admin_notes ?? '',
                    $inq->created_at?->format('Y-m-d H:i') ?? '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function filteredInquiries(
        string $statusFilter,
        string $leadFilter,
        string $searchQuery,
        string $sortBy = 'latest'
    ): Collection {
        $query = QuoteInquiry::query();

        if ($statusFilter !== '' && array_key_exists($statusFilter, QuoteInquiry::STATUSES)) {
            $query->where('status', $statusFilter);
        }

        if ($leadFilter === 'unassigned') {
            $query->whereNull('assigned_lead')->orWhere('assigned_lead', '');
        } elseif ($leadFilter !== '') {
            $query->where('assigned_lead', $leadFilter);
        }

        match ($sortBy) {
            'oldest' => $query->oldest(),
            'company' => $query->orderBy('company_name'),
            default => $query->latest(),
        };

        $items = $query->get();

        if ($searchQuery === '') {
            return $items;
        }

        $needle = mb_strtolower($searchQuery);

        return $items->filter(function (QuoteInquiry $inq) use ($needle): bool {
            $haystack = mb_strtolower(implode(' ', [
                $inq->reference_code,
                $inq->company_name,
                $inq->full_name,
                $inq->email,
                $inq->city,
                $inq->facility_type,
                $inq->assigned_lead ?? '',
                implode(' ', $inq->selected_services ?? []),
            ]));

            return str_contains($haystack, $needle);
        })->values();
    }

    private function generateReferenceCode(): string
    {
        do {
            $code = 'SRV-' . date('Y') . '-' . strtoupper(Str::random(4));
        } while (QuoteInquiry::where('reference_code', $code)->exists());

        return $code;
    }
}
