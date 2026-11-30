@extends('layouts.app')
@section('title', 'Detail Pembayaran | Boolock')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><h1 class="h2 mb-0">Detail pembayaran</h1><a class="btn btn-primary" href="{{ route('admin.payments.edit', $payment) }}">Verifikasi/ubah status</a></div>
<div class="card border-0 shadow-sm"><div class="card-body">
    <p><strong>Kode booking:</strong> {{ $payment->booking->booking_code }}</p><p><strong>Lapangan:</strong> {{ $payment->booking->court->name }}</p>
    <p><strong>Customer:</strong> {{ $payment->booking->user->name }}</p><p><strong>Metode:</strong> {{ $payment->paymentMethod->name }}</p>
    <p><strong>Jumlah:</strong> Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</p><p><strong>Status:</strong> {{ ucfirst($payment->payment_status) }}</p>
    <p><strong>Referensi:</strong> {{ $payment->transaction_reference ?: '—' }}</p><p><strong>Tanggal:</strong> {{ $payment->payment_date?->format('d M Y H:i') ?: '—' }}</p>
    <p class="mb-0"><strong>Catatan:</strong> {{ $payment->notes ?: '—' }}</p>
</div></div>
@endsection
