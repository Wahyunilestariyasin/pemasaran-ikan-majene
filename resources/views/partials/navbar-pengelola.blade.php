<style>
    .pm-navbar {
        background: linear-gradient(100deg, #c9efed 0%, #b8cde2 100%);
        min-height: 82px;
        display: flex;
        align-items: center;
    }

    .pm-navbar-inner {
        width: min(100% - 64px, 1416px);
        margin: auto;
        display: flex;
        align-items: center;
        gap: 42px;
    }

    .pm-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        color: #183642;
        font-weight: 800;
        font-size: 21px;
        white-space: nowrap;
    }

    .pm-logo,
    .pm-avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #3c5d7b;
        color: #fff;
        font-weight: 700;
        font-size: 14px;
        flex: none;
    }

    .pm-navlinks {
        display: flex;
        align-items: center;
        gap: 38px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .pm-navlinks a {
        color: #172e3a;
        text-decoration: none;
        font-size: 16px;
        font-weight: 500;
        white-space: nowrap;
    }

    .pm-navlinks a.active {
        color: #365d80;
        font-weight: 800;
    }

    .pm-nav-user {
        margin-left: auto;
        border: 0;
        cursor: pointer;
    }

    .pm-nav-user .pm-avatar {
        background: #08765f;
        width: 46px;
        height: 46px;
    }

    @media(max-width: 800px) {
        .pm-navbar-inner {
            width: calc(100% - 32px);
            gap: 18px;
            flex-wrap: wrap;
            padding: 14px 0;
        }

        .pm-navlinks {
            order: 3;
            width: 100%;
            gap: 20px;
            overflow-x: auto;
            padding: 4px 0;
        }

        .pm-brand {
            font-size: 18px;
        }

        .pm-navlinks a {
            font-size: 14px;
        }
    }
</style>

<header class="pm-navbar">
    <div class="pm-navbar-inner">

        <a class="pm-brand" href="{{ route('pengelola.dashboard') }}">
            <span class="pm-logo">IM</span>
            <span>Ikan Majene</span>
        </a>

        <nav aria-label="Navigasi Pengelola">
            <ul class="pm-navlinks">

                <li>
                    <a class="{{ request()->routeIs('pengelola.dashboard') ? 'active' : '' }}"
                       href="{{ route('pengelola.dashboard') }}">
                        Dashboard
                    </a>
                </li>

                <li>
                    <a class="{{ request()->routeIs('pengelola.ikan.*') ? 'active' : '' }}"
                       href="{{ route('pengelola.ikan.index') }}">
                        Data Ikan
                    </a>
                </li>

                <li>
                    <a class="{{ request()->routeIs('pengelola.nelayan.*') ? 'active' : '' }}"
                       href="{{ route('pengelola.nelayan.index') }}">
                        Data Nelayan
                    </a>
                </li>

                <li>
                    <a class="{{ request()->routeIs('pengelola.pesanan.*') ? 'active' : '' }}"
                       href="{{ route('pengelola.pesanan.index') }}">
                        Pesanan Masuk
                    </a>
                </li>

            </ul>
        </nav>

        <div class="pm-nav-user pm-avatar"
             title="{{ auth()->user()->nama }}">
            {{ collect(preg_split('/\s+/', trim(auth()->user()->nama)))->take(2)->map(fn($bagian) => mb_substr($bagian, 0, 1))->implode('') }}
        </div>

    </div>
</header>