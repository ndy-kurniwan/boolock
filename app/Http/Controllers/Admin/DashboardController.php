<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'bookingCount' => Booking::count(),
            'pendingBookingCount' => Booking::where('status', 'pending')->count(),
            'pendingPaymentCount' => Payment::where('payment_status', 'pending')->count(),
            'revenue' => Payment::where('payment_status', 'paid')->sum('amount'),
        ]);
    }
}
