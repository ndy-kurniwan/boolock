@extends('layouts.app')
@section('title', 'Kelola Akun | Boolock')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">Akun pengguna</h1>
    <a class="btn btn-primary" href="{{ route('admin.users.create') }}">Tambah akun</a>
</div>
<div class="card border-0 shadow-sm"><div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th>Nama</th><th>Email</th><th>Telepon</th><th>Role</th><th></th></tr></thead>
        <tbody>
        @forelse ($users as $user)
            <tr>
                <td><a href="{{ route('admin.users.show', $user) }}">{{ $user->name }}</a></td>
                <td>{{ $user->email }}</td><td>{{ $user->phone ?: '—' }}</td>
                <td><span @class(['badge', 'bg-primary' => $user->role === 'admin', 'bg-secondary' => $user->role !== 'admin'])>{{ ucfirst($user->role) }}</span></td>
                <td class="text-end text-nowrap">
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.users.edit', $user) }}">Ubah</a>
                    <form class="d-inline" method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus akun ini?')">
                        @csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td class="text-center text-secondary py-4" colspan="5">Belum ada akun.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection
