<?php

namespace App\Http\Controllers;

use App\Models\ClientReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminReviewController extends Controller
{
    public function index(): View
    {
        $reviews = ClientReview::query()->latest()->get();

        return view('admin.reviews.index', [
            'reviews' => $reviews,
            'approvedCount' => $reviews->where('is_approved', true)->count(),
            'hiddenCount' => $reviews->where('is_approved', false)->count(),
        ]);
    }

    public function toggleApproval(ClientReview $review): RedirectResponse
    {
        $review->update(['is_approved' => ! $review->is_approved]);

        return back()->with(
            'status',
            $review->is_approved
                ? "Approved and published review by {$review->reviewer_name}."
                : "Hid review by {$review->reviewer_name} from the homepage."
        );
    }

    public function destroy(ClientReview $review): RedirectResponse
    {
        $name = $review->reviewer_name;
        $review->delete();

        return back()->with('status', "Deleted review by {$name}.");
    }
}
