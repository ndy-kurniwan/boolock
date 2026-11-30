@extends('layouts.app')
@section('title', 'Pembayaran | Boolock')
@section('content')
<h1 class="h2 mb-4">Verifikasi pembayaran</h1>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Kode booking</th><th>Customer</th><th>Metode</th><th>Jumlah</th><th>Status</th><th>Tanggal</th><th></th></tr></thead>
    <tbody>
    @forelse ($payments as $payment)
        <tr><td>{{ $payment->booking->booking_code }}</td><td>{{ $payment->booking->user->name }}</td><td>{{ $payment->paymentMethod->name }}</td>
            <td>Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</td><td>{{ ucfirst($payment->payment_status) }}</td><td>{{ $payment->payment_date?->format('d M Y H:i') ?: '—' }}</td>
            <td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.payments.show', $payment) }}">Detail/verifikasi</a></td></tr>
    @empty
        <tr><td class="text-center text-secondary py-4" colspan="7">Belum ada pembayaran.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $payments->links() }}</div>
@endsection
