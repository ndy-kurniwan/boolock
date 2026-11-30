<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = auth()->user();

        return view('customer.dashboard', [
            'bookingCount' => $user->bookings()->count(),
            'upcomingBookings' => $user->bookings()
                ->with('court')
                ->whereDate('booking_date', '>=', today())
                ->whereIn('status', ['pending', 'confirmed'])
                ->orderBy('booking_date')
                ->orderBy('start_time')
                ->limit(5)
                ->get(),
        ]);
    }
}
