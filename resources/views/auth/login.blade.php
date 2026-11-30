@extends('layouts.app')

@section('title', 'Masuk | Boolock')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-5">
        <div class="card shadow-lg border-0 rounded-lg mt-5">
            <div class="card-header">
                <h1 class="text-center fw-light my-4 h3">Masuk ke Boolock</h1>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('login.store') }}">
                    @csrf
                    <div class="form-floating mb-3">
                        <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@contoh.com" autocomplete="email" required autofocus>
                        <label for="email">Email</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" id="password" name="password" type="password" placeholder="Password" autocomplete="current-password" required>
                        <label for="password">Password</label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" id="remember" name="remember" type="checkbox" value="1">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                        <a class="small" href="{{ route('register') }}">Daftar sebagai customer</a>
                        <button class="btn btn-primary" type="submit">Masuk</button>
                    </div>
                </form>
            </div>
            <div class="card-footer text-center py-3">
                <div class="small">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></div>
            </div>
        </div>
    </div>
</div>
@endsection
