@extends('layouts.app')
@section('title', 'Jam Operasional | Boolock')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">Jam operasional</h1>
    <a class="btn btn-primary" href="{{ route('admin.operating-hours.create') }}">Tambah jadwal</a>
</div>
<div class="card border-0 shadow-sm"><div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th>Lapangan</th><th>Hari</th><th>Jam</th><th></th></tr></thead>
        <tbody>
        @php($dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'])
        @forelse ($operatingHours as $hours)
            <tr>
                <td>{{ $hours->court->name }}</td><td>{{ $dayNames[$hours->day_of_week] }}</td>
                <td>{{ $hours->is_closed ? 'Tutup' : substr($hours->open_time, 0, 5).'–'.substr($hours->close_time, 0, 5) }}</td>
                <td class="text-end text-nowrap">
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.operating-hours.edit', $hours) }}">Ubah</a>
                    <form class="d-inline" method="POST" action="{{ route('admin.operating-hours.destroy', $hours) }}" onsubmit="return confirm('Hapus jadwal ini?')">
                        @csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td class="text-center text-secondary py-4" colspan="4">Belum ada jadwal.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
<div class="mt-3">{{ $operatingHours->links() }}</div>
@endsection
