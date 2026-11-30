@extends('layouts.app')
@section('title', $booking->booking_code.' | Boolock')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><h1 class="h2 mb-1">{{ $booking->booking_code }}</h1><p class="text-secondary mb-0">Detail pemesanan</p></div>
    @if ($booking->status === 'pending')
        <form method="POST" action="{{ route('customer.bookings.cancel', $booking) }}" onsubmit="return confirm('Batalkan pemesanan ini?')">@csrf @method('PATCH')<button class="btn btn-outline-danger">Batalkan</button></form>
    @endif
</div>
<div class="card border-0 shadow-sm mb-4"><div class="card-body">
    <p><strong>Lapangan:</strong> {{ $booking->court->name }}</p><p><strong>Jadwal:</strong> {{ $booking->booking_date->format('d M Y') }}, {{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }} ({{ $booking->duration }} jam)</p>
    <p><strong>Total:</strong> Rp {{ number_format((float) $booking->total_price, 0, ',', '.') }}</p><p><strong>Status:</strong> {{ ucfirst($booking->status) }}</p><p class="mb-0"><strong>Catatan:</strong> {{ $booking->notes ?: '—' }}</p>
</div></div>
@php($latestPayment = $booking->payments->sortByDesc('id')->first())
@if ($latestPayment)
    <div class="card border-0 shadow-sm mb-4"><div class="card-body">
        <h2 class="h5">Pembayaran</h2><p>{{ $latestPayment->paymentMethod->name }} · {{ ucfirst($latestPayment->payment_status) }}</p>
        @if ($latestPayment->payment_status === 'pending')<p class="text-secondary mb-0">Bukti pembayaran sedang menunggu verifikasi admin.</p>@endif
    </div></div>
@elseif (in_array($booking->status, ['pending', 'confirmed'], true) && $paymentMethods->isNotEmpty())
    <div class="card border-0 shadow-sm mb-4"><div class="card-body">
        <h2 class="h5">Pembayaran</h2><p>Pilih metode pembayaran. Jumlah yang harus dibayar: <strong>Rp {{ number_format((float) $booking->total_price, 0, ',', '.') }}</strong>.</p>
        <form method="POST" action="{{ route('customer.bookings.payments.store', $booking) }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3"><label class="form-label" for="payment_method_id">Metode pembayaran</label><select class="form-select" id="payment_method_id" name="payment_method_id" required>
                <option value="">Pilih metode</option>@foreach ($paymentMethods as $method)<option value="{{ $method->id }}" @selected(old('payment_method_id') == $method->id)>{{ $method->name }}{{ $method->type === 'gateway' ? ' (simulasi)' : '' }}</option>@endforeach
            </select></div>
            @foreach ($paymentMethods as $method)
                @if ($method->type === 'manual')
                    <div class="small text-secondary mb-2">{{ $method->name }}: {{ $method->provider }} · {{ $method->account_number }} · a.n. {{ $method->account_name }}</div>
                @endif
            @endforeach
            <div class="mb-3"><label class="form-label" for="proof_image">Bukti transfer <span class="text-secondary">(wajib untuk transfer manual)</span></label><input class="form-control" id="proof_image" name="proof_image" type="file" accept=".jpg,.jpeg,.png,.webp"></div>
            <div class="mb-3"><label class="form-label" for="transaction_reference">Nomor referensi transaksi</label><input class="form-control" id="transaction_reference" name="transaction_reference" value="{{ old('transaction_reference') }}" maxlength="150"></div>
            <div class="mb-3"><label class="form-label" for="payment_notes">Catatan</label><textarea class="form-control" id="payment_notes" name="notes" rows="2">{{ old('notes') }}</textarea></div>
            <button class="btn btn-primary" type="submit">Kirim pembayaran</button>
        </form>
    </div></div>
@endif
@if ($booking->review)
    <div class="card border-0 shadow-sm"><div class="card-body">
        <h2 class="h5">Ulasan Anda</h2><p class="text-warning mb-1">{{ str_repeat('★', $booking->review->rating) }}</p><p>{{ $booking->review->comment }}</p>
        <form method="POST" action="{{ route('customer.reviews.update', $booking->review) }}" class="mb-2">@csrf @method('PUT')
            <div class="row g-2"><div class="col-sm-3"><select class="form-select" name="rating" required>@foreach (range(1,5) as $rating)<option value="{{ $rating }}" @selected(old('rating', $booking->review->rating) === $rating)>{{ $rating }} / 5</option>@endforeach</select></div><div class="col-sm"><input class="form-control" name="comment" value="{{ old('comment', $booking->review->comment) }}" maxlength="2000" placeholder="Ubah komentar"></div><div class="col-sm-auto"><button class="btn btn-outline-primary">Ubah</button></div></div>
        </form>
        <form method="POST" action="{{ route('customer.reviews.destroy', $booking->review) }}" onsubmit="return confirm('Hapus ulasan ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus ulasan</button></form>
    </div></div>
@elseif ($booking->status === 'completed')
    <div class="card border-0 shadow-sm"><div class="card-body">
        <h2 class="h5">Beri ulasan</h2>
        <form method="POST" action="{{ route('customer.reviews.store') }}">@csrf<input type="hidden" name="booking_id" value="{{ $booking->id }}">
            <div class="mb-3"><label class="form-label" for="rating">Rating</label><select class="form-select" id="rating" name="rating" required>@foreach (range(5,1) as $rating)<option value="{{ $rating }}">{{ $rating }} / 5</option>@endforeach</select></div>
            <div class="mb-3"><label class="form-label" for="comment">Komentar</label><textarea class="form-control" id="comment" name="comment" rows="3" maxlength="2000"></textarea></div>
            <button class="btn btn-primary">Kirim ulasan</button>
        </form>
    </div></div>
@endif
@endsection
