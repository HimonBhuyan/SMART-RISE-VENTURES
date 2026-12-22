<?php

namespace App\Http\Controllers;

use App\Models\QuoteInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminInquiryController extends Controller
{
    private const SESSION_KEY = 'srv_admin_authenticated';

    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->get(self::SESSION_KEY) === true) {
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
        $request->session()->put(self::SESSION_KEY, true);

        return redirect()->route('admin.inquiries.index');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(self::SESSION_KEY);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function index(Request $request): View|RedirectResponse
    {
        if ($request->session()->get(self::SESSION_KEY) !== true) {
            return redirect()->route('admin.login');
        }

        $statusFilter = trim((string) $request->query('status', ''));
        $searchQuery = trim((string) $request->query('q', ''));

        $inquiries = $this->filteredInquiries($statusFilter, $searchQuery);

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
            'searchQuery' => $searchQuery,
            'statuses' => QuoteInquiry::STATUSES,
            'leads' => QuoteInquiry::LEADS,
        ]);
    }

    public function update(Request $request, QuoteInquiry $inquiry): RedirectResponse
    {
        if ($request->session()->get(self::SESSION_KEY) !== true) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(QuoteInquiry::STATUSES))],
            'assigned_lead' => ['nullable', 'string', 'max:120'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $inquiry->update($validated);

        return back()->with('status', "Saved updates for inquiry {$inquiry->reference_code}.");
    }

    public function destroy(Request $request, QuoteInquiry $inquiry): RedirectResponse
    {
        if ($request->session()->get(self::SESSION_KEY) !== true) {
            return redirect()->route('admin.login');
        }

        $ref = $inquiry->reference_code;
        $inquiry->delete();

        return back()->with('status', "Removed inquiry {$ref} from the queue.");
    }

    public function export(Request $request): StreamedResponse|RedirectResponse
    {
        if ($request->session()->get(self::SESSION_KEY) !== true) {
            return redirect()->route('admin.login');
        }

        $statusFilter = trim((string) $request->query('status', ''));
        $searchQuery = trim((string) $request->query('q', ''));
        $inquiries = $this->filteredInquiries($statusFilter, $searchQuery);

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

    private function filteredInquiries(string $statusFilter, string $searchQuery): Collection
    {
        $query = QuoteInquiry::query()->latest();

        if ($statusFilter !== '' && array_key_exists($statusFilter, QuoteInquiry::STATUSES)) {
            $query->where('status', $statusFilter);
        }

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
}
