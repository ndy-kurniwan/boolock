@extends('layouts.app')
@section('title', $court->name.' | Boolock')
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div><h1 class="h2">{{ $court->name }}</h1><p class="text-secondary">{{ $court->description }}</p></div>
    <a class="btn btn-primary" href="{{ route('admin.courts.edit', $court) }}">Ubah lapangan</a>
</div>
<div class="card border-0 shadow-sm"><div class="card-body">
    <p><strong>Harga:</strong> Rp {{ number_format((float) $court->price_per_hour, 0, ',', '.') }} / jam</p>
    <p><strong>Status:</strong> {{ ucfirst($court->status) }}</p>
    <p><strong>Jadwal:</strong> {{ $court->operating_hours_count }} hari</p>
    <p class="mb-0"><strong>Pemesanan:</strong> {{ $court->bookings_count }}</p>
</div></div>
@endsection
