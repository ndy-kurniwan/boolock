@extends('layouts.app')
@section('title', 'Profil Saya | Boolock')
@section('content')
<div class="row justify-content-center"><div class="col-lg-7">
    <h1 class="h2 mb-4">Profil saya</h1>
    <div class="card border-0 shadow-sm"><div class="card-body p-4">
        <form method="POST" action="{{ route('profile.update') }}">@csrf @method('PATCH')
            <div class="mb-3"><label class="form-label" for="name">Nama</label><input class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" maxlength="100" required></div>
            <div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control" id="email" name="email" type="email" value="{{ old('email', $user->email) }}" maxlength="150" required></div>
            <div class="mb-4"><label class="form-label" for="phone">Telepon</label><input class="form-control" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" maxlength="20"></div>
            <button class="btn btn-primary">Simpan profil</button>
        </form>
    </div></div>
</div></div>
@endsection
