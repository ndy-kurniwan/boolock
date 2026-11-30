@extends('layouts.app')
@section('title', 'Pemesanan Saya | Boolock')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><h1 class="h2 mb-0">Pemesanan saya</h1><a class="btn btn-primary" href="{{ route('courts.index') }}">Pesan lapangan</a></div>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Kode</th><th>Lapangan</th><th>Waktu</th><th>Total</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse ($bookings as $booking)
        <tr><td>{{ $booking->booking_code }}</td><td>{{ $booking->court->name }}</td><td>{{ $booking->booking_date->format('d M Y') }}<br>{{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}</td>
            <td>Rp {{ number_format((float) $booking->total_price, 0, ',', '.') }}</td><td>{{ ucfirst($booking->status) }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('customer.bookings.show', $booking) }}">Detail</a></td></tr>
    @empty
        <tr><td class="text-center text-secondary py-4" colspan="6">Anda belum memiliki pemesanan.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $bookings->links() }}</div>
@endsection
