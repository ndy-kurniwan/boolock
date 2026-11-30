<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Boolock')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">Boolock</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavigation">
                <div class="navbar-nav me-auto">
                    <a class="nav-link" href="{{ route('courts.index') }}">Lapangan</a>
                    @auth
                        @if (auth()->user()->role === 'admin')
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                            <a class="nav-link" href="{{ route('admin.bookings.index') }}">Pemesanan</a>
                            <a class="nav-link" href="{{ route('admin.payments.index') }}">Pembayaran</a>
                        @else
                            <a class="nav-link" href="{{ route('customer.dashboard') }}">Dashboard</a>
                            <a class="nav-link" href="{{ route('customer.bookings.index') }}">Pemesanan Saya</a>
                        @endif
                    @endauth
                </div>
                <div class="navbar-nav align-items-lg-center gap-lg-2">
                    @auth
                        <a class="nav-link" href="{{ route('profile.edit') }}">{{ auth()->user()->name }}</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-light btn-sm" type="submit">Keluar</button>
                        </form>
                    @else
                        <a class="nav-link" href="{{ route('login') }}">Masuk</a>
                        <a class="btn btn-light btn-sm text-primary" href="{{ route('register') }}">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
