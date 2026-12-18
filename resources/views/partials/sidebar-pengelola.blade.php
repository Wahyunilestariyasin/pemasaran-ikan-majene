<style>
    .pengelola-sidebar {
        width: 255px;
        min-width: 255px;
        min-height: 100vh;
        background: linear-gradient(180deg, #315b80 0%, #234665 100%);
        color: #fff;
        padding: 28px 18px;
        display: flex;
        flex-direction: column;
    }

    .ps-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 5px 10px 35px;
        color: #fff;
        text-decoration: none;
        font-size: 19px;
        font-weight: 800;
    }

    .ps-logo {
        width: 43px;
        height: 43px;
        border-radius: 12px;
        background: #e0f2ed;
        color: #08765f;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        font-weight: 800;
    }

    .ps-label {
        color: #b9ccdc;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.3px;
        padding: 0 12px;
        margin-bottom: 12px;
    }

    .ps-menu {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .ps-menu a {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 13px 14px;
        border-radius: 10px;
        color: #e0eaf2;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: .2s;
    }

    .ps-menu a i {
        font-size: 18px;
        width: 22px;
        text-align: center;
    }

    .ps-menu a:hover {
        background: rgba(255,255,255,.12);
        color: #fff;
    }

    .ps-menu a.active {
        background: #e0f2ed;
        color: #08765f;
        font-weight: 700;
    }

    .ps-bottom {
        margin-top: auto;
        padding-top: 25px;
    }

    .ps-user {
        border-top: 1px solid rgba(255,255,255,.2);
        padding: 20px 8px 15px;
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .ps-avatar {
        width: 39px;
        height: 39px;
        flex: none;
        border-radius: 50%;
        background: #e0f2ed;
        color: #08765f;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 13px;
    }

    .ps-user-name {
        font-size: 13px;
        font-weight: 700;
        color: #fff;
    }

    .ps-user-role {
        font-size: 11px;
        color: #c4d4e1;
    }

    .ps-logout {
        display: flex;
        align-items: center;
        gap: 13px;
        width: 100%;
        padding: 12px 14px;
        background: transparent;
        border: 0;
        border-radius: 10px;
        color: #ffd2cd;
        text-align: left;
        font-size: 14px;
        font-weight: 600;
    }

    .ps-logout:hover {
        background: rgba(255,255,255,.12);
    }

    @media(max-width: 850px) {
        .pengelola-sidebar {
            width: 100%;
            min-width: 100%;
            min-height: auto;
            padding: 15px;
        }

        .ps-brand {
            padding: 0 5px 15px;
        }

        .ps-label,
        .ps-bottom {
            display: none;
        }

        .ps-menu {
            flex-direction: row;
            overflow-x: auto;
            padding-bottom: 5px;
        }

        .ps-menu a {
            white-space: nowrap;
            padding: 10px 12px;
        }
    }

    .menu-icon {
        display: inline-block;
        width: 25px;
        font-size: 18px;
        text-align: center;
        margin-right: 0px;
    }

</style>

<aside class="pengelola-sidebar">

    <a href="{{ route('pengelola.dashboard') }}" class="ps-brand">
        <span class="ps-logo">IM</span>
        <span>Ikan Majene</span>
    </a>

    <div class="ps-label">MENU UTAMA</div>

    <nav class="ps-menu">

        <a href="{{ route('pengelola.dashboard') }}"
           class="{{ request()->routeIs('pengelola.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid"></i>
            Dashboard
        </a>

        <a href="{{ route('pengelola.ikan.index') }}"
           class="{{ request()->routeIs('pengelola.ikan.*') ? 'active' : '' }}">
           <span class="menu-icon">🐟</span>
           Data Ikan
        </a>

        <a href="{{ route('pengelola.nelayan.index') }}"
           class="{{ request()->routeIs('pengelola.nelayan.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            Data Nelayan
        </a>

        <a href="{{ route('pengelola.pesanan.index') }}"
           class="{{ request()->routeIs('pengelola.pesanan.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i>
            Pesanan Masuk
        </a>

        <a href="{{ route('profile.edit') }}"
           class="{{ request()->routeIs('profile.edit') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i>
            Profil
        </a>

    </nav>

    <div class="ps-bottom">

        @php
            $namaPengelola = auth()->user()->nama;
            $inisial = collect(preg_split('/\s+/', trim($namaPengelola)))
                ->take(2)
                ->map(fn($bagian) => mb_substr($bagian, 0, 1))
                ->implode('');
        @endphp

        <div class="ps-user">
            <div class="ps-avatar">{{ $inisial }}</div>

            <div>
                <div class="ps-user-name">{{ $namaPengelola }}</div>
                <div class="ps-user-role">Pengelola</div>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="ps-logout">
                <i class="bi bi-box-arrow-left"></i>
                Keluar
            </button>
        </form>

    </div>

</aside>