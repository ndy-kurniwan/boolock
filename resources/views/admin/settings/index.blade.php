@extends('layouts.app')
@section('title', 'Pengaturan | Boolock')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">Pengaturan aplikasi</h1>
    <a class="btn btn-primary" href="{{ route('admin.settings.create') }}">Tambah pengaturan</a>
</div>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Kunci</th><th>Nilai</th><th></th></tr></thead>
    <tbody>
    @forelse ($settings as $setting)
        <tr><td><a href="{{ route('admin.settings.show', $setting) }}">{{ $setting->setting_key }}</a></td><td>{{ \Illuminate\Support\Str::limit($setting->setting_value, 100) }}</td>
            <td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.settings.edit', $setting) }}">Ubah</a>
                <form class="d-inline" method="POST" action="{{ route('admin.settings.destroy', $setting) }}" onsubmit="return confirm('Hapus pengaturan ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
            </td></tr>
    @empty
        <tr><td class="text-center text-secondary py-4" colspan="3">Belum ada pengaturan.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $settings->links() }}</div>
@endsection
