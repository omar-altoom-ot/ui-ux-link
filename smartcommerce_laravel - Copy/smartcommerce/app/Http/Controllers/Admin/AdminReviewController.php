<?php

namespace App\Http\Controllers\Admin;

use App\Models\Review;
use Illuminate\Http\Request;

class AdminReviewController extends AdminController
{
    public function index(Request $request)
    {
        $request->validate(['status' => ['nullable', 'in:pending,approved']]);

        $reviews = Review::with(['product', 'user'])
            ->when($request->input('status') === 'pending', fn ($query) => $query->where('is_approved', false))
            ->when($request->input('status') === 'approved', fn ($query) => $query->where('is_approved', true))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return $this->page('admin.reviews.index', [
            'reviews' => $reviews,
            'pendingCount' => Review::where('is_approved', false)->count(),
        ]);
    }

    public function toggle(Review $review)
    {
        $review->update(['is_approved' => ! $review->is_approved]);

        return response()->json($this->savedData($review->is_approved ? 'Review approved.' : 'Review hidden from the storefront.'));
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return response()->json($this->savedData('Review deleted.'));
    }
}
