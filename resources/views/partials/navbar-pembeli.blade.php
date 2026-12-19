@php
    $inisial = \Illuminate\Support\Str::of(Auth::user()->nama)
        ->explode(' ')
        ->filter()
        ->take(1)
        ->map(fn($k) => mb_strtoupper(mb_substr($k, 0, 1)))
        ->implode('');
@endphp

<style>
    .bn-navbar {
        background: linear-gradient(90deg, #cbf0ef, #afc3de);
        padding: 12px 0;
        position: relative;
        z-index: 20;
        font-family: 'Poppins', sans-serif;
    }

    .bn-inner {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px 30px;
        max-width: 1140px;
        margin: 0 auto;
        padding: 0 15px;
    }

    .bn-brand {
        display: flex;
        align-items: center;
        gap: 9px;
        font-weight: 700;
        font-size: 17px;
        color: #3b5b7a;
        text-decoration: none;
    }

    .bn-logo {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        background: #3b5b7a;
        color: #fff;
        font-size: 9px;
        font-weight: 700;
    }

    .bn-links {
        display: flex;
        align-items: center;
        gap: 26px;
        margin: 0 auto 0 0;
        padding: 0;
        list-style: none;
    }

    .bn-links a {
        font-size: 13px;
        font-weight: 500;
        color: #17303a;
        text-decoration: none;
    }

    .bn-links a.active,
    .bn-links a:hover {
        color: #3b5b7a;
        font-weight: 600;
    }

    .bn-profil {
        position: relative;
    }

    .bn-profil summary {
        list-style: none;
    }

    .bn-profil summary::-webkit-details-marker {
        display: none;
    }

    .bn-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        background: #dfeaf5;
        color: #3b5b7a;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .bn-menu {
        position: absolute;
        z-index: 100;
        right: 0;
        top: 42px;
        width: 190px;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 6px 24px rgba(15, 46, 61, .16);
        padding: 8px 16px;
    }

    .bn-menu a,
    .bn-menu button {
        display: block;
        width: 100%;
        text-align: left;
        background: none;
        border: 0;
        padding: 9px 0;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        color: #0f2e3d;
        text-decoration: none;
        cursor: pointer;
    }

    .bn-menu form {
        border-top: 1px solid #eceff3;
        margin: 0;
    }

    .bn-menu button {
        color: #c0281c;
    }


    .bn-trigger {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
    }

    .bn-nama {
        font-size: 12px;
        font-weight: 600;
        color: #17303a;
    }

    @media (max-width: 767px) {
        .bn-profil {
            margin-left: auto;
        }

        .bn-links {
            order: 3;
            width: 100%;
            margin: 0;
        }
    }
</style>

<header class="bn-navbar">
    <div class="bn-inner">
        <a class="bn-brand" href="{{ route('pembeli.dashboard') }}">
            <span class="bn-logo">IM</span>
            <span>Ikan Majene</span>
        </a>

        <ul class="bn-links">
            <li>
                <a class="{{ request()->routeIs('pembeli.katalog', 'ikan.show') ? 'active' : '' }}"
                    href="{{ route('pembeli.katalog') }}">Katalog Ikan</a>
            </li>
            <li>
                <a class="{{ request()->routeIs('pembeli.pesanan.*', 'pembeli.riwayat') ? 'active' : '' }}"
                    href="{{ route('pembeli.pesanan.index') }}">Riwayat Pesanan</a>
            </li>
        </ul>

        <div class="bn-profil">
            <button type="button" class="bn-trigger" id="bn-tombol-profil"
                    aria-label="Menu profil" aria-haspopup="true" aria-expanded="false" aria-controls="bn-menu-profil">
                <span class="bn-nama">{{ Auth::user()->nama }}</span>
                <span class="bn-avatar">{{ $inisial }}</span>
            </button>

            <div class="bn-menu" id="bn-menu-profil" hidden>
                <a href="{{ route('profile.edit') }}">Profil saya</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Keluar</button>
                </form>
            </div>
        </div>
    </div>
</header>

<script>
    (function () {
        const tombol = document.getElementById('bn-tombol-profil');
        const menu = document.getElementById('bn-menu-profil');
        if (!tombol || !menu) return;

        function atur(buka) {
            menu.hidden = !buka;
            tombol.setAttribute('aria-expanded', buka ? 'true' : 'false');
        }

        tombol.addEventListener('click', function (e) {
            e.stopPropagation();
            atur(menu.hidden);
        });
        document.addEventListener('click', function (e) {
            if (!menu.hidden && !menu.contains(e.target)) atur(false);
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !menu.hidden) { atur(false); tombol.focus(); }
        });
    })();
</script>