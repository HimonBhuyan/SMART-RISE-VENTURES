<?php

namespace App\Http\Controllers;

use App\Models\IndustrySector;
use App\Models\Service;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(): View
    {
        return view('about', [
            'serviceCount' => Service::count(),
            'sectors' => IndustrySector::orderBy('sort_order')->get(),
        ]);
    }
}
