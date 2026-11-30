@extends('layouts.app')
@section('title', 'Verifikasi Pembayaran | Boolock')
@section('content')
<h1 class="h2 mb-4">Verifikasi pembayaran</h1>
<div class="card border-0 shadow-sm mb-4"><div class="card-body">
    <p><strong>Booking:</strong> {{ $payment->booking->booking_code }} · {{ $payment->booking->court->name }}</p>
    <p><strong>Customer:</strong> {{ $payment->booking->user->name }} ({{ $payment->booking->user->email }})</p>
    <p><strong>Metode:</strong> {{ $payment->paymentMethod->name }}</p>
    <p><strong>Jumlah:</strong> Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</p>
    @if ($payment->proof_image)
        <a class="btn btn-outline-primary" href="{{ route('admin.payments.proof', $payment) }}" target="_blank" rel="noopener">Lihat bukti pembayaran</a>
    @endif
</div></div>
<div class="card border-0 shadow-sm"><div class="card-body">
    <form method="POST" action="{{ route('admin.payments.update', $payment) }}">
        @csrf @method('PUT')
        <div class="mb-3"><label class="form-label" for="payment_status">Status pembayaran</label><select class="form-select" id="payment_status" name="payment_status" required>
            @foreach (['pending' => 'Menunggu', 'paid' => 'Terverifikasi/lunas', 'rejected' => 'Ditolak', 'failed' => 'Gagal', 'refunded' => 'Dikembalikan'] as $value => $label)
                <option value="{{ $value }}" @selected(old('payment_status', $payment->payment_status) === $value)>{{ $label }}</option>
            @endforeach
        </select></div>
        <div class="mb-3"><label class="form-label" for="notes">Catatan</label><textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes', $payment->notes) }}</textarea></div>
        <button class="btn btn-primary" type="submit">Simpan verifikasi</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.payments.index') }}">Kembali</a>
    </form>
</div></div>
@endsection
