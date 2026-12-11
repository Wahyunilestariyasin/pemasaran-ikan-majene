{{--
    Navbar bersama (sticky). Isi menu mengikuti status login & role:
    - guest     : Beranda, Katalog, Tentang Sistem, Login, Daftar
    - pembeli   : Dashboard, Katalog, Pesanan Saya, Riwayat Pesanan, Profil
    - pengelola : Dashboard, Data Ikan, Data Nelayan, Pesanan, Profil
    - admin     : Dashboard, Kelola Pengguna, Profil
    Format item: [label, ikon, route, pola route untuk status aktif]
--}}
@php
    $user = auth()->user();
    $role = $user ? strtolower($user->role) : null;

    $menus = match ($role) {
        'pembeli' => [
            ['Dashboard', 'bi-grid', 'pembeli.dashboard', ['pembeli.dashboard']],
            ['Katalog', 'bi-shop', 'pembeli.katalog', ['pembeli.katalog', 'ikan.show']],
            ['Pesanan Saya', 'bi-cart-check', 'pembeli.pesanan.index', ['pembeli.pesanan.*']],
            ['Riwayat Pesanan', 'bi-clock-history', 'pembeli.riwayat', ['pembeli.riwayat']],
            ['Profil', 'bi-person-circle', 'profile.edit', ['profile.*']],
        ],
        'pengelola' => [
            ['Dashboard', 'bi-grid', 'pengelola.dashboard', ['pengelola.dashboard']],
            ['Data Ikan', 'bi-tags', 'pengelola.ikan.index', ['pengelola.ikan.*']],
            ['Data Nelayan', 'bi-people', 'pengelola.nelayan.index', ['pengelola.nelayan.*']],
            ['Pesanan', 'bi-receipt', 'pengelola.pesanan.index', ['pengelola.pesanan.*']],
            ['Profil', 'bi-person-circle', 'profile.edit', ['profile.*']],
        ],
        'admin' => [
            ['Dashboard', 'bi-grid', 'admin.dashboard', ['admin.dashboard']],
            ['Kelola Pengguna', 'bi-person-gear', 'admin.pengguna.index', ['admin.pengguna.*']],
            ['Profil', 'bi-person-circle', 'profile.edit', ['profile.*']],
        ],
        default => [
            ['Beranda', 'bi-house', 'home', ['home']],
            ['Katalog', 'bi-shop', 'katalog', ['katalog', 'ikan.show']],
        ],
    };

    $brandUrl = $role ? route($role . '.dashboard') : route('home');
@endphp

<nav class="navbar navbar-expand-lg sticky-top site-navbar">
    <div class="container">
        <a class="navbar-brand site-brand" href="{{ $brandUrl }}">
            <i class="bi bi-water"></i> IKAN MAJENE
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu"
            aria-controls="navbarMenu" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav me-auto ms-lg-4 gap-lg-1">
                @foreach ($menus as [$label, $icon, $routeName, $active])
                    <li class="nav-item">
                        <a class="nav-link @if (request()->routeIs(...$active)) active @endif"
                            @if (request()->routeIs(...$active)) aria-current="page" @endif href="{{ route($routeName) }}">
                            <i class="bi {{ $icon }} me-1"></i>{{ $label }}
                        </a>
                    </li>
                @endforeach

                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#tentang">
                            <i class="bi bi-info-circle me-1"></i>Tentang Sistem
                        </a>
                    </li>
                @endguest
            </ul>

            <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2 mt-3 mt-lg-0">
                @auth
                    <div class="nav-user me-lg-2">
                        <i class="bi bi-person-circle text-primary"></i> {{ $user->nama }}
                        <small>{{ $user->role }}</small>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-logout w-100">
                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-login">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-register">Daftar Pembeli</a>
                    <a href="{{ route('register.pengelola') }}" class="btn btn-outline-primary">Daftar Pengelola</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
