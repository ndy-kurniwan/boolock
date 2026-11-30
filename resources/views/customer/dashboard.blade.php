@extends('layouts.app')

@section('title', 'Dashboard Customer | Boolock')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h2 mb-1">Halo, {{ auth()->user()->name }}</h1>
        <p class="text-secondary mb-0">Kelola pemesanan lapangan Anda.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('courts.index') }}">Cari lapangan</a>
</div>
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="text-secondary">Total pemesanan</div>
        <div class="display-6 fw-semibold">{{ $bookingCount }}</div>
    </div>
</div>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h2 class="h5">Pemesanan mendatang</h2>
        @forelse ($upcomingBookings as $booking)
            <div class="d-flex flex-wrap justify-content-between gap-2 border-top py-3">
                <div>
                    <strong>{{ $booking->court->name }}</strong>
                    <div class="text-secondary">{{ $booking->booking_date->format('d M Y') }} · {{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}</div>
                </div>
                <a class="btn btn-sm btn-outline-primary align-self-center" href="{{ route('customer.bookings.show', $booking) }}">Detail</a>
            </div>
        @empty
            <p class="text-secondary mb-0">Belum ada pemesanan mendatang.</p>
        @endforelse
        <a class="btn btn-link px-0 mt-2" href="{{ route('customer.bookings.index') }}">Lihat semua pemesanan</a>
    </div>
</div>
@endsection
