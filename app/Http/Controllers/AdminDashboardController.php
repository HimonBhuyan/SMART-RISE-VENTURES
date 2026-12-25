<?php

namespace App\Http\Controllers;

use App\Models\IndustrySector;
use App\Models\QuoteInquiry;
use App\Models\Service;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $inquiries = QuoteInquiry::query()->latest()->get();
        $totalInquiries = $inquiries->count();

        $stageCounts = [];
        foreach (QuoteInquiry::STATUSES as $key => $label) {
            $stageCounts[$key] = $inquiries->where('status', $key)->count();
        }

        $quotedCount = $stageCounts['quoted'] ?? 0;
        $conversionRate = $totalInquiries > 0 ? (int) round(($quotedCount / $totalInquiries) * 100) : 0;

        $serviceDemand = collect();
        foreach ($inquiries as $inquiry) {
            foreach ($inquiry->selected_services ?? [] as $serviceName) {
                $serviceDemand[$serviceName] = ($serviceDemand[$serviceName] ?? 0) + 1;
            }
        }
        $serviceDemand = $serviceDemand->sortDesc()->take(6);

        $leadWorkload = [];
        foreach (QuoteInquiry::LEADS as $lead) {
            $leadWorkload[$lead] = $inquiries->where('assigned_lead', $lead)->count();
        }
        $leadWorkload['Unassigned'] = $inquiries->filter(fn (QuoteInquiry $i) => blank($i->assigned_lead))->count();

        return view('admin.dashboard', [
            'totalInquiries' => $totalInquiries,
            'stageCounts' => $stageCounts,
            'conversionRate' => $conversionRate,
            'servicesCount' => Service::count(),
            'featuredServicesCount' => Service::where('is_featured', true)->count(),
            'sectorsCount' => IndustrySector::count(),
            'serviceDemand' => $serviceDemand,
            'leadWorkload' => $leadWorkload,
            'recentInquiries' => $inquiries->take(6),
            'statuses' => QuoteInquiry::STATUSES,
        ]);
    }

    public function settings(): View
    {
        return view('admin.settings', [
            'company' => config('company'),
            'leads' => QuoteInquiry::LEADS,
            'statuses' => QuoteInquiry::STATUSES,
            'systemInfo' => [
                'php_version' => PHP_VERSION,
                'laravel_version' => app()->version(),
                'environment' => app()->environment(),
                'db_connection' => config('database.default'),
                'inquiries_count' => QuoteInquiry::count(),
                'services_count' => Service::count(),
                'sectors_count' => IndustrySector::count(),
            ],
        ]);
    }
}

