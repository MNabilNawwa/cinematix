<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cinematix</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-cinematix.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/cinematix.css') }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark navbar-cinema sticky-top">
        <div class="container">
            <a class="navbar-brand brand d-flex align-items-center" href="{{ route('home') }}">
                <img src="{{ asset('images/logo-cinematix.png') }}" alt="Cinematix" width="28" height="28" class="me-2">CINEMA<span>TIX</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    @if (auth()->check() && auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('films.*') ? 'active' : '' }}" href="{{ route('films.index') }}">Film</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('studios.*') ? 'active' : '' }}" href="{{ route('studios.index') }}">Studio</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('jadwals.*') ? 'active' : '' }}" href="{{ route('jadwals.index') }}">Jadwal</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('keuangan.*') ? 'active' : '' }}" href="{{ route('keuangan.index') }}">Keuangan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pemesanans.*') ? 'active' : '' }}" href="{{ route('pemesanans.index') }}">Pembatalan</a>
                        </li>
                    @endif
                    @if (auth()->check() && auth()->user()->isCustomer())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pemesanans.*') || request()->routeIs('checkout.*') ? 'active' : '' }}" href="{{ route('pemesanans.index') }}">Tiket Saya</a>
                        </li>
                    @endif
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @auth
                        <span class="text-secondary small"><i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-orange btn-sm">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-orange btn-sm">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4 flex-grow-1">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="footer-cinema py-3 text-center small">
        &copy; 2026 Cinematix. Tiket bioskop online.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/b