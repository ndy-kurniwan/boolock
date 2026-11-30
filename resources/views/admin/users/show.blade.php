@extends('layouts.app')
@section('title', $user->name.' | Boolock')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">{{ $user->name }}</h1>
    <a class="btn btn-primary" href="{{ route('admin.users.edit', $user) }}">Ubah akun</a>
</div>
<div class="card border-0 shadow-sm"><div class="card-body">
    <p><strong>Email:</strong> {{ $user->email }}</p><p><strong>Telepon:</strong> {{ $user->phone ?: '—' }}</p>
    <p><strong>Role:</strong> {{ ucfirst($user->role) }}</p><p class="mb-0"><strong>Terdaftar:</strong> {{ $user->created_at?->format('d M Y') }}</p>
</div></div>
@endsection
