@extends('layouts.app')

@section('title', 'Dashboard Admin | Boolock')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h2 mb-1">Dashboard Admin</h1>
        <p class="text-secondary mb-0">Ringkasan operasional Boolock.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('admin.courts.create') }}">Tambah lapangan</a>
</div>
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary">Semua pemesanan</div><div class="display-6 fw-semibold">{{ $bookingCount }}</div></div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary">Menunggu konfirmasi</div><div class="display-6 fw-semibold">{{ $pendingBookingCount }}</div></div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary">Pembayaran menunggu</div><div class="display-6 fw-semibold">{{ $pendingPaymentCount }}</div></div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary">Pendapatan terverifikasi</div><div class="h3 mt-2">Rp {{ number_format((float) $revenue, 0, ',', '.') }}</div></div></div></div>
</div>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h2 class="h5 mb-3">Kelola Boolock</h2>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-primary" href="{{ route('admin.courts.index') }}">Lapangan</a>
            <a class="btn btn-outline-primary" href="{{ route('admin.operating-hours.index') }}">Jam operasional</a>
            <a class="btn btn-outline-primary" href="{{ route('admin.bookings.index') }}">Pemesanan</a>
            <a class="btn btn-outline-primary" href="{{ route('admin.payments.index') }}">Pembayaran</a>
            <a class="btn btn-outline-primary" href="{{ route('admin.payment-methods.index') }}">Metode pembayaran</a>
            <a class="btn btn-outline-primary" href="{{ route('admin.reviews.index') }}">Ulasan</a>
            <a class="btn btn-outline-primary" href="{{ route('admin.settings.index') }}">Pengaturan</a>
            <a class="btn btn-outline-primary" href="{{ route('admin.users.index') }}">Akun pengguna</a>
        </div>
    </div>
</div>
@endsection
