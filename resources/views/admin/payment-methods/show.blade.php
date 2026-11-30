@extends('layouts.app')
@section('title', $paymentMethod->name.' | Boolock')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><h1 class="h2 mb-0">{{ $paymentMethod->name }}</h1><a class="btn btn-primary" href="{{ route('admin.payment-methods.edit', $paymentMethod) }}">Ubah</a></div>
<div class="card border-0 shadow-sm"><div class="card-body">
    <p><strong>Tipe:</strong> {{ ucfirst($paymentMethod->type) }}</p><p><strong>Provider:</strong> {{ $paymentMethod->provider ?: '—' }}</p>
    <p><strong>Nomor rekening:</strong> {{ $paymentMethod->account_number ?: '—' }}</p><p><strong>Nama pemilik:</strong> {{ $paymentMethod->account_name ?: '—' }}</p>
    <p class="mb-0"><strong>Status:</strong> {{ ucfirst($paymentMethod->status) }} · {{ $paymentMethod->payments_count }} pembayaran tercatat</p>
</div></div>
@endsection
