@extends('layouts.app')
@section('title', 'Detail Jam Operasional | Boolock')
@section('content')
<h1 class="h2 mb-4">Detail jam operasional</h1>
<div class="card border-0 shadow-sm"><div class="card-body">
    @php($dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'])
    <p><strong>Lapangan:</strong> {{ $operatingHour->court->name }}</p>
    <p><strong>Hari:</strong> {{ $dayNames[$operatingHour->day_of_week] }}</p>
    <p class="mb-0"><strong>Jadwal:</strong> {{ $operatingHour->is_closed ? 'Tutup' : substr($operatingHour->open_time, 0, 5).'–'.substr($operatingHour->close_time, 0, 5) }}</p>
</div></div>
@endsection
