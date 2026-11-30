<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReviewController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'booking_id' => [
                'required',
                'integer',
                Rule::exists('bookings', 'id')->where('user_id', $request->user()->getKey())->where('status', 'completed'),
                Rule::unique('reviews', 'booking_id'),
            ],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        $booking = $request->user()->bookings()->whereKey($validated['booking_id'])->firstOrFail();
        $booking->review()->create([
            'user_id' => $request->user()->getKey(),
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return redirect()->route('customer.bookings.show', $booking)->with('status', 'Ulasan berhasil dikirim.');
    }

    public function update(Request $request, Review $review): RedirectResponse
    {
        abort_unless($review->user_id === $request->user()->getKey(), 404);

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        $review->update($validated);

        return back()->with('status', 'Ulasan berhasil diperbarui.');
    }

    public function destroy(Request $request, Review $review): RedirectResponse
    {
        abort_unless($review->user_id === $request->user()->getKey(), 404);
        $booking = Booking::findOrFail($review->booking_id);
        $review->delete();

        return redirect()->route('customer.bookings.show', $booking)->with('status', 'Ulasan berhasil dihapus.');
    }
}
