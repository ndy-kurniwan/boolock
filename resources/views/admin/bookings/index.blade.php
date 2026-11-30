@extends('layouts.app')
@section('title', 'Pemesanan | Boolock')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><h1 class="h2 mb-0">Kelola pemesanan</h1><a class="btn btn-primary" href="{{ route('admin.bookings.create') }}">Buat pemesanan</a></div>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Kode</th><th>Customer</th><th>Lapangan</th><th>Tanggal/jam</th><th>Total</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse ($bookings as $booking)
        <tr><td><a href="{{ route('admin.bookings.show', $booking) }}">{{ $booking->booking_code }}</a></td><td>{{ $booking->user->name }}</td><td>{{ $booking->court->name }}</td>
            <td>{{ $booking->booking_date->format('d M Y') }}<br><span class="text-secondary">{{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}</span></td>
            <td>Rp {{ number_format((float) $booking->total_price, 0, ',', '.') }}</td><td><span class="badge text-bg-secondary">{{ ucfirst($booking->status) }}</span></td>
            <td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.bookings.edit', $booking) }}">Ubah</a></td></tr>
    @empty
        <tr><td class="text-center text-secondary py-4" colspan="7">Belum ada pemesanan.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $bookings->links() }}</div>
@endsection
