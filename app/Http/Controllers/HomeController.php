<?php

namespace App\Http\Controllers;

use App\Models\ClientReview;
use App\Models\IndustrySector;
use App\Models\Service;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $services = Service::query()
            ->orderBy('order_number')
            ->get();

        $categories = $services->pluck('category')->unique()->values();

        $sectors = IndustrySector::query()
            ->orderBy('sort_order')
            ->get();

        $reviews = collect();
        $reviewCount = 0;
        $averageRating = 5.0;

        if (Schema::hasTable('client_reviews')) {
            $approved = ClientReview::query()->where('is_approved', true)->latest();
            $reviewCount = (clone $approved)->count();
            $averageRating = $reviewCount > 0 ? round((float) (clone $approved)->avg('rating'), 1) : 5.0;
            $reviews = $approved->take(6)->get();
        }

        return view('home', [
            'services' => $services,
            'categories' => $categories,
            'sectors' => $sectors,
            'reviews' => $reviews,
            'reviewCount' => $reviewCount,
            'averageRating' => $averageRating,
        ]);
    }
}
