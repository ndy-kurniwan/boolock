@extends('layouts.app')
@section('title', 'Detail Pemesanan | Boolock')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><h1 class="h2 mb-0">{{ $booking->booking_code }}</h1><a class="btn btn-primary" href="{{ route('admin.bookings.edit', $booking) }}">Ubah status</a></div>
<div class="card border-0 shadow-sm"><div class="card-body">
    <p><strong>Customer:</strong> {{ $booking->user->name }} ({{ $booking->user->email }})</p><p><strong>Lapangan:</strong> {{ $booking->court->name }}</p>
    <p><strong>Waktu:</strong> {{ $booking->booking_date->format('d M Y') }}, {{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }} ({{ $booking->duration }} jam)</p>
    <p><strong>Total:</strong> Rp {{ number_format((float) $booking->total_price, 0, ',', '.') }}</p><p><strong>Status:</strong> {{ ucfirst($booking->status) }}</p>
    <p><strong>Catatan:</strong> {{ $booking->notes ?: '—' }}</p>
    <h2 class="h5 mt-4">Pembayaran</h2>
    @forelse ($booking->payments as $payment)
        <p>{{ $payment->paymentMethod->name }} · {{ ucfirst($payment->payment_status) }} · Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}
            <a href="{{ route('admin.payments.show', $payment) }}">Detail</a>
        </p>
    @empty<p class="text-secondary">Belum ada pembayaran.</p>@endforelse
    <h2 class="h5 mt-4">Ulasan</h2>
    @if ($booking->review)<p>{{ $booking->review->rating }}/5 · {{ $booking->review->comment }}</p>@else<p class="text-secondary">Belum ada ulasan.</p>@endif
</div></div>
@endsection
