<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>@yield('title', 'Hotwheels Collector')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --hc-dark: #131B2B;
            --hc-navy: #2F4A63;
            --hc-teal: #5B91A3;
            --hc-mint: #CFEAE0;
        }
        body {
            background-color: var(--hc-mint);
            color: var(--hc-dark);
        }
        .hc-navbar {
            background-color: var(--hc-dark);
            border-bottom: 3px solid var(--hc-teal);
        }
        .hc-navbar .navbar-brand {
            color: var(--hc-mint);
            letter-spacing: 0.3px;
        }
        .hc-navbar .navbar-brand:hover {
            color: #ffffff;
        }
        .hc-navbar .nav-link {
            color: rgba(255, 255, 255, 0.78);
        }
        .hc-navbar .nav-link:hover,
        .hc-navbar .nav-link.active {
            color: var(--hc-mint);
            font-weight: 600;
        }
        .card {
            border: 1px solid rgba(91, 145, 163, 0.3);
        }
        .card-header.bg-dark {
            background-color: var(--hc-navy) !important;
        }
        .table-dark th {
            background-color: var(--hc-dark) !important;
            border-color: var(--hc-navy);
        }
        .btn-primary {
            background-color: var(--hc-navy);
            border-color: var(--hc-navy);
        }
        .btn-primary:hover,
        .btn-primary:focus {
            background-color: var(--hc-dark);
            border-color: var(--hc-dark);
        }
        .btn-secondary {
            background-color: var(--hc-teal);
            border-color: var(--hc-teal);
        }
        .btn-secondary:hover {
            background-color: var(--hc-navy);
            border-color: var(--hc-navy);
        }
        .hc-badge-teal {
            background-color: var(--hc-teal);
            color: #ffffff;
        }
    </style>
</head>
<body>

    {{-- NAVBAR (posisi diatas) --}}
    <nav class="navbar navbar-expand-lg navbar-dark hc-navbar shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{route('dashboard')}}">Hotwheels Collector</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarnav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarnav">
                <ul class="navbar-nav me-auto">
                    {{-- Dashboard --}}
                    <li class="nav-item">
                        <a class="nav-link {{request()->routeIs('dashboard') ? 'active':''}}" href="{{route('dashboard')}}">Dashboard</a>
                    </li>
                    {{-- Koleksi --}}
                    <li class="nav-item">
                        <a class="nav-link {{request()->routeIs('koleksi.*') ? 'active':''}}" href="{{route('koleksi.index')}}">Koleksi Saya</a>
                    </li>
                    {{-- Wishlist --}}
                    <li class="nav-item">
                        <a class="nav-link {{request()->routeIs('wishlist.*') ? 'active':''}}" href="{{route('wishlist.index')}}">Wishlist</a>
                    </li>
                    {{-- Kategori --}}
                    <li class="nav-item">
                        <a class="nav-link {{request()->routeIs('kategori.*') ? 'active':''}}" href="{{route('kategori.index')}}">Kategori</a>
                    </li>
                </ul>

                {{-- INFO LOGIN dan LOGOUT --}}
                <div class="d-flex align-items-center text-white gap-3">
                    {{-- mengambil nama user dari tabel db kolektor ketika login --}}
                    <a href="{{route('profile.edit')}}" class="small text-white text-decoration-none">
                        Hallo, <strong style="color: var(--hc-mint);">{{Auth::user()?->NamaKolektor ?? Auth::user()?->Email}}</strong>
                    </a>
                    {{-- Logout --}}
                    <form method="POST" action="{{route('logout')}}" class="m-0">
                        @csrf
                        {{-- keamanan untuk mencegah pemalsuan request form--}}
                        <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

{{-- Tampilan Utama --}}
<div class="container pb-5">
    {{-- Mengecek apakah notifikasi sukses --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{session('success')}}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    {{-- tempat halaman lain --}}
    @yield('content')
</div>

    {{-- tombol tutup alert dengan memanggil javascript --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>