<?php

namespace App\Http\Controllers;

use App\Models\ClientReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        if ($request->filled('website_url')) {
            return redirect()->to(route('home') . '#client-reviews')
                ->with('review_status', 'Thank you! Your review has been received.');
        }

        $validated = $request->validateWithBag('review', [
            'reviewer_name' => ['required', 'string', 'min:2', 'max:80'],
            'company_or_role' => ['nullable', 'string', 'max:120'],
            'service_used' => ['nullable', 'string', 'max:120'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        ClientReview::create([
            'reviewer_name' => $validated['reviewer_name'],
            'company_or_role' => $validated['company_or_role'] ?? null,
            'service_used' => $validated['service_used'] ?? null,
            'rating' => (int) $validated['rating'],
            'comment' => $validated['comment'],
            'is_approved' => false,
        ]);

        return redirect()->to(route('home') . '#client-reviews')
            ->with('review_status', 'Thank you! Your review has been submitted and is pending approval.');
    }
}
