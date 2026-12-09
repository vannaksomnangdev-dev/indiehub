<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    private const FILTERS = ['pending', 'approved', 'rejected', 'all'];

    public function index(Request $request): View
    {
        $status = $request->query('status', 'pending');

        if (! in_array($status, self::FILTERS, true)) {
            $status = 'pending';
        }

        $reviews = Review::with(['user', 'game'])
            ->when($status !== 'all', fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.reviews.index', [
            'reviews' => $reviews,
            'status' => $status,
            'filters' => self::FILTERS,
        ]);
    }

    public function approve(Review $review): RedirectResponse
    {
        $review->status = Review::STATUS_APPROVED;
        $review->save();

        return back()->with('success', 'Review approved. It is now public.');
    }

    public function reject(Review $review): RedirectResponse
    {
        $review->status = Review::STATUS_REJECTED;
        $review->save();

        return back()->with('success', 'Review rejected.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('success', 'Review deleted.');
    }
}
