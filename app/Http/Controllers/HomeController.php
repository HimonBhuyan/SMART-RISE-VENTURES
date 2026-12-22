<?php

namespace App\Http\Controllers;

use App\Models\IndustrySector;
use App\Models\Service;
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

        return view('home', [
            'services' => $services,
            'categories' => $categories,
            'sectors' => $sectors,
        ]);
    }
}
