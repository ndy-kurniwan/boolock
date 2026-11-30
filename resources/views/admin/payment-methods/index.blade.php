@extends('layouts.app')
@section('title', 'Metode Pembayaran | Boolock')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><h1 class="h2 mb-0">Metode pembayaran</h1><a class="btn btn-primary" href="{{ route('admin.payment-methods.create') }}">Tambah metode</a></div>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Nama</th><th>Tipe</th><th>Provider</th><th>Status</th><th>Pembayaran</th><th></th></tr></thead>
    <tbody>
    @forelse ($paymentMethods as $method)
        <tr><td><a href="{{ route('admin.payment-methods.show', $method) }}">{{ $method->name }}</a></td><td>{{ ucfirst($method->type) }}</td><td>{{ $method->provider ?: '—' }}</td><td>{{ ucfirst($method->status) }}</td><td>{{ $method->payments_count }}</td>
            <td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.payment-methods.edit', $method) }}">Ubah</a>
                <form class="d-inline" method="POST" action="{{ route('admin.payment-methods.destroy', $method) }}" onsubmit="return confirm('Hapus metode pembayaran ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
            </td></tr>
    @empty
        <tr><td class="text-center text-secondary py-4" colspan="6">Belum ada metode pembayaran.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $paymentMethods->links() }}</div>
@endsection
