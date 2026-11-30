<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Court;
use App\Models\User;
use App\Services\BookingCreator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(): View
    {
        return view('admin.bookings.index', [
            'bookings' => Booking::query()->with(['court', 'user'])->latest('booking_date')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.bookings.create', [
            'users' => User::query()->where('role', 'customer')->orderBy('name')->get(),
            'courts' => Court::query()->where('status', 'available')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, BookingCreator $bookingCreator): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', Rule::exists('users', 'id')->where('role', 'customer')],
            'court_id' => ['required', 'integer', 'exists:courts,id'],
            'booking_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'duration' => ['required', 'integer', 'between:1,12'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $user = User::findOrFail($validated['user_id']);
        unset($validated['user_id']);
        $bookingCreator->create($user, $validated);

        return redirect()->route('admin.bookings.index')->with('status', 'Pemesanan berhasil dibuat.');
    }

    public function show(Booking $booking): View
    {
        return view('admin.bookings.show', [
            'booking' => $booking->load(['court', 'user', 'payments.paymentMethod', 'review']),
        ]);
    }

    public function edit(Booking $booking): View
    {
        return view('admin.bookings.edit', compact('booking'));
    }

    public function update(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'confirmed', 'cancelled', 'completed', 'expired'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $booking->update($validated);

        return redirect()->route('admin.bookings.show', $booking)->with('status', 'Pemesanan berhasil diperbarui.');
    }

    public function destroy(Booking $booking): RedirectResponse
    {
        $booking->update(['status' => 'cancelled']);

        return redirect()->route('admin.bookings.index')->with('status', 'Pemesanan dibatalkan.');
    }
}
