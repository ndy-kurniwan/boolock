@extends('layouts.app')
@section('title', 'Ubah Status Pemesanan | Boolock')
@section('content')
<h1 class="h2 mb-4">Ubah pemesanan {{ $booking->booking_code }}</h1>
<div class="card border-0 shadow-sm"><div class="card-body p-4">
    <p>{{ $booking->user->name }} · {{ $booking->court->name }} · {{ $booking->booking_date->format('d M Y') }} · {{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}</p>
    <form method="POST" action="{{ route('admin.bookings.update', $booking) }}">
        @csrf @method('PUT')
        <div class="mb-3"><label class="form-label" for="status">Status</label><select class="form-select" id="status" name="status" required>
            @foreach (['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'cancelled' => 'Dibatalkan', 'completed' => 'Selesai', 'expired' => 'Kedaluwarsa'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $booking->status) === $value)>{{ $label }}</option>
            @endforeach
        </select></div>
        <div class="mb-3"><label class="form-label" for="notes">Catatan</label><textarea class="form-control" id="notes" name="notes">{{ old('notes', $booking->notes) }}</textarea></div>
        <button class="btn btn-primary">Simpan</button><a class="btn btn-outline-secondary" href="{{ route('admin.bookings.show', $booking) }}">Kembali</a>
    </form>
</div></div>
@endsection
