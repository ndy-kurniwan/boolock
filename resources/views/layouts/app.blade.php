<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Boolock')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="{{ asset('templateBoolock/dist/css/styles.css') }}" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js" crossorigin="anonymous" defer></script>
</head>
<body @class([
    'sb-nav-fixed' => auth()->check(),
    'bg-primary' => ! auth()->check() && request()->routeIs('login', 'register'),
    'bg-light d-flex flex-column min-vh-100' => ! auth()->check() && ! request()->routeIs('login', 'register'),
])>
    @auth
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <a class="navbar-brand ps-3" href="{{ route('home') }}">Boolock</a>
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" type="button" aria-label="Buka atau tutup navigasi">
                <i class="fas fa-bars"></i>
            </button>
            <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user fa-fw"></i>
                        <span class="ms-2">{{ auth()->user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item" type="submit">Keluar</button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>

        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            @if (auth()->user()->role === 'admin')
                                <div class="sb-sidenav-menu-heading">Administrasi</div>
                                <a @class(['nav-link', 'active' => request()->routeIs('admin.dashboard')]) href="{{ route('admin.dashboard') }}">
                                    <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                    Dashboard
                                </a>
                                <a @class(['nav-link', 'active' => request()->routeIs('admin.users.*')]) href="{{ route('admin.users.index') }}">
                                    <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                                    Akun pengguna
                                </a>
                                <a @class(['nav-link', 'active' => request()->routeIs('admin.courts.*')]) href="{{ route('admin.courts.index') }}">
                                    <div class="sb-nav-link-icon"><i class="fas fa-volleyball-ball"></i></div>
                                    Lapangan
                                </a>
                                <a @class(['nav-link', 'active' => request()->routeIs('admin.operating-hours.*')]) href="{{ route('admin.operating-hours.index') }}">
                                    <div class="sb-nav-link-icon"><i class="fas fa-clock"></i></div>
                                    Jam operasional
                                </a>
                                <a @class(['nav-link', 'active' => request()->routeIs('admin.bookings.*')]) href="{{ route('admin.bookings.index') }}">
                                    <div class="sb-nav-link-icon"><i class="fas fa-calendar-check"></i></div>
                                    Pemesanan
                                </a>
                                <a @class(['nav-link', 'active' => request()->routeIs('admin.payment-methods.*')]) href="{{ route('admin.payment-methods.index') }}">
                                    <div class="sb-nav-link-icon"><i class="fas fa-credit-card"></i></div>
                                    Metode pembayaran
                                </a>
                                <a @class(['nav-link', 'active' => request()->routeIs('admin.payments.*')]) href="{{ route('admin.payments.index') }}">
                                    <div class="sb-nav-link-icon"><i class="fas fa-money-check-alt"></i></div>
                                    Pembayaran
                                </a>
                                <a @class(['nav-link', 'active' => request()->routeIs('admin.reviews.*')]) href="{{ route('admin.reviews.index') }}">
                                    <div class="sb-nav-link-icon"><i class="fas fa-star"></i></div>
                                    Ulasan
                                </a>
                                <a @class(['nav-link', 'active' => request()->routeIs('admin.settings.*')]) href="{{ route('admin.settings.index') }}">
                                    <div class="sb-nav-link-icon"><i class="fas fa-cog"></i></div>
                                    Pengaturan
                                </a>
                            @else
                                <div class="sb-sidenav-menu-heading">Customer</div>
                                <a @class(['nav-link', 'active' => request()->routeIs('customer.dashboard')]) href="{{ route('customer.dashboard') }}">
                                    <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                    Dashboard
                                </a>
                                <a @class(['nav-link', 'active' => request()->routeIs('courts.*')]) href="{{ route('courts.index') }}">
                                    <div class="sb-nav-link-icon"><i class="fas fa-volleyball-ball"></i></div>
                                    Cari lapangan
                                </a>
                                <a @class(['nav-link', 'active' => request()->routeIs('customer.bookings.*')]) href="{{ route('customer.bookings.index') }}">
                                    <div class="sb-nav-link-icon"><i class="fas fa-calendar-check"></i></div>
                                    Pemesanan saya
                                </a>
                                <a @class(['nav-link', 'active' => request()->routeIs('profile.*')]) href="{{ route('profile.edit') }}">
                                    <div class="sb-nav-link-icon"><i class="fas fa-user-cog"></i></div>
                                    Profil
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Masuk sebagai:</div>
                        {{ auth()->user()->name }}
                    </div>
                </nav>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        @include('layouts.partials.alerts')
                        @yield('content')
                    </div>
                </main>
                @include('layouts.partials.footer')
            </div>
        </div>
    @else
        @if (request()->routeIs('login', 'register'))
            <div id="layoutAuthentication">
                <div id="layoutAuthentication_content">
                    <main>
                        <div class="container">
                            @include('layouts.partials.alerts')
                            @yield('content')
                        </div>
                    </main>
                </div>
                <div id="layoutAuthentication_footer">
                    @include('layouts.partials.footer')
                </div>
            </div>
        @else
            <nav class="navbar navbar-expand navbar-dark bg-dark">
                <a class="navbar-brand ps-3" href="{{ route('home') }}">Boolock</a>
                <div class="ms-auto d-flex align-items-center gap-3 me-3">
                    <a class="nav-link text-white" href="{{ route('courts.index') }}">Lapangan</a>
                    <a class="nav-link text-white" href="{{ route('login') }}">Masuk</a>
                    <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Daftar</a>
                </div>
            </nav>
            <main class="container py-4 flex-grow-1">
                @include('layouts.partials.alerts')
                @yield('content')
            </main>
            @include('layouts.partials.footer')
        @endif
    @endauth
    <script src="{{ asset('templateBoolock/dist/js/scripts.js') }}"></script>
</body>
</html>
