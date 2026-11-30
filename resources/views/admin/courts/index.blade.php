@extends('layouts.app')

@section('title', 'Kelola Lapangan | Boolock')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">Kelola lapangan</h1>
    <a class="btn btn-primary" href="{{ route('admin.courts.create') }}">Tambah lapangan</a>
</div>
<div class="card border-0 shadow-sm"><div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th>Lapangan</th><th>Harga/jam</th><th>Status</th><th>Jadwal</th><th>Pemesanan</th><th></th></tr></thead>
        <tbody>
        @forelse ($courts as $court)
            <tr>
                <td><a href="{{ route('admin.courts.show', $court) }}">{{ $court->name }}</a></td>
                <td>Rp {{ number_format((float) $court->price_per_hour, 0, ',', '.') }}</td>
                <td><span class="badge text-bg-secondary">{{ ucfirst($court->status) }}</span></td>
                <td>{{ $court->operating_hours_count }}</td>
                <td>{{ $court->bookings_count }}</td>
                <td class="text-end text-nowrap">
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.courts.edit', $court) }}">Ubah</a>
                    <form class="d-inline" method="POST" action="{{ route('admin.courts.destroy', $court) }}" onsubmit="return confirm('Hapus lapangan ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td class="text-center text-secondary py-4" colspan="6">Belum ada lapangan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
<div class="mt-3">{{ $courts->links() }}</div>
@endsection
