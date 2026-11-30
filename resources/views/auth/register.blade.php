@extends('layouts.app')

@section('title', 'Daftar | Boolock')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-md-5">
                <h1 class="h3 mb-4">Buat akun customer</h1>
                <form method="POST" action="{{ route('register.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="name">Nama</label>
                        <input class="form-control" id="name" name="name" value="{{ old('name') }}" maxlength="100" autocomplete="name" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" maxlength="150" autocomplete="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="phone">Nomor telepon <span class="text-secondary">(opsional)</span></label>
                        <input class="form-control" id="phone" name="phone" type="tel" value="{{ old('phone') }}" maxlength="20" autocomplete="tel">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <input class="form-control" id="password" name="password" type="password" minlength="8" autocomplete="new-password" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="password_confirmation">Ulangi password</label>
                        <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" required>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Daftar</button>
                </form>
                <p class="text-center text-secondary mt-4 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
