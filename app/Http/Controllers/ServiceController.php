<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $selectedCategory = trim((string) $request->query('category', ''));
        $searchQuery = trim((string) $request->query('q', ''));

        $allServices = Service::query()
            ->orderBy('order_number')
            ->get();

        $categories = $allServices->pluck('category')->unique()->values();

        $filteredServices = $allServices->filter(function (Service $service) use ($selectedCategory, $searchQuery): bool {
            if ($selectedCategory !== '' && $service->category !== $selectedCategory) {
                return false;
            }

            if ($searchQuery !== '') {
                $haystack = mb_strtolower(
                    $service->title . ' ' .
                    $service->tagline . ' ' .
                    $service->summary . ' ' .
                    implode(' ', $service->scope_items ?? [])
                );

                return str_contains($haystack, mb_strtolower($searchQuery));
            }

            return true;
        })->values();

        return view('services.index', [
            'services' => $filteredServices,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'searchQuery' => $searchQuery,
            'totalCount' => $allServices->count(),
        ]);
    }

    public function show(Service $service): View
    {
        $relatedServices = Service::query()
            ->where('id', '!=', $service->id)
            ->orderBy('order_number')
            ->take(3)
            ->get();

        return view('services.show', [
            'service' => $service,
            'relatedServices' => $relatedServices,
        ]);
    }
}
