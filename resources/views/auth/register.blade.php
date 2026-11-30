@extends('layouts.app')

@section('title', 'Daftar | Boolock')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-lg border-0 rounded-lg mt-5">
            <div class="card-header">
                <h1 class="text-center fw-light my-4 h3">Buat akun customer</h1>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('register.store') }}">
                    @csrf
                    <div class="form-floating mb-3">
                        <input class="form-control" id="name" name="name" value="{{ old('name') }}" maxlength="100" placeholder="Nama lengkap" autocomplete="name" required autofocus>
                        <label for="name">Nama</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" maxlength="150" placeholder="nama@contoh.com" autocomplete="email" required>
                        <label for="email">Email</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" id="phone" name="phone" type="tel" value="{{ old('phone') }}" maxlength="20" placeholder="Nomor telepon" autocomplete="tel">
                        <label for="phone">Nomor telepon (opsional)</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" id="password" name="password" type="password" minlength="8" placeholder="Password" autocomplete="new-password" required>
                        <label for="password">Password</label>
                    </div>
                    <div class="form-floating mb-4">
                        <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" minlength="8" placeholder="Ulangi password" autocomplete="new-password" required>
                        <label for="password_confirmation">Ulangi password</label>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                        <a class="small" href="{{ route('login') }}">Sudah punya akun? Masuk</a>
                        <button class="btn btn-primary" type="submit">Daftar</button>
                    </div>
                </form>
            </div>
            <div class="card-footer text-center py-3">
                <div class="small">Pendaftaran hanya membuat akun customer.</div>
            </div>
        </div>
    </div>
</div>
@endsection
