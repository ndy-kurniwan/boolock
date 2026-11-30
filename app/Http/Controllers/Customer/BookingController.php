<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Court;
use App\Models\PaymentMethod;
use App\Services\BookingCreator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        return view('customer.bookings.index', [
            'bookings' => $request->user()->bookings()
                ->with(['court', 'payments.paymentMethod', 'review'])
                ->latest('booking_date')
                ->paginate(10),
        ]);
    }

    public function create(Request $request): View
    {
        $validated = $request->validate([
            'court_id' => ['nullable', 'integer', 'exists:courts,id'],
        ]);

        return view('customer.bookings.create', [
            'courts' => Court::query()
                ->where('status', 'available')
                ->with(['operatingHours' => fn ($query) => $query->orderBy('day_of_week')])
                ->orderBy('name')
                ->get(),
            'selectedCourtId' => $validated['court_id'] ?? null,
        ]);
    }

    public function store(Request $request, BookingCreator $bookingCreator): RedirectResponse
    {
        $validated = $request->validate([
            'court_id' => ['required', 'integer', 'exists:courts,id'],
            'booking_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'duration' => ['required', 'integer', 'between:1,12'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $booking = $bookingCreator->create($request->user(), $validated);

        return redirect()->route('customer.bookings.show', $booking)
            ->with('status', 'Pemesanan berhasil dibuat. Silakan lanjutkan pembayaran.');
    }

    public function show(Request $request, Booking $booking): View
    {
        abort_unless($booking->user_id === $request->user()->getKey(), 404);

        return view('customer.bookings.show', [
            'booking' => $booking->load(['court', 'payments.paymentMethod', 'review']),
            'paymentMethods' => PaymentMethod::query()
                ->where('status', 'active')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->getKey(), 404);

        if ($booking->status !== 'pending' || $booking->payments()->whereIn('payment_status', ['pending', 'paid'])->exists()) {
            return back()->withErrors([
                'booking' => 'Pemesanan hanya dapat dibatalkan sebelum pembayaran dikirim atau dikonfirmasi.',
            ]);
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()->route('customer.bookings.index')->with('status', 'Pemesanan berhasil dibatalkan.');
    }
}
