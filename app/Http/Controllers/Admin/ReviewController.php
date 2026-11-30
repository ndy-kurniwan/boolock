<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        return view('admin.reviews.index', [
            'reviews' => Review::query()->with(['user', 'booking.court'])->latest()->paginate(15),
        ]);
    }

    public function show(Review $review): View
    {
        return view('admin.reviews.show', [
            'review' => $review->load(['user', 'booking.court']),
        ]);
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return redirect()->route('admin.reviews.index')->with('status', 'Ulasan berhasil dihapus.');
    }
}
