
<style>
    .admin-sidebar {
        width: 255px;
        min-width: 255px;
        min-height: 100vh;
        background: linear-gradient(180deg, #244b70 0%, #183651 100%);
        color: #fff;
        padding: 28px 18px;
        display: flex;
        flex-direction: column;
    }

    .as-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 5px 10px 35px;
        color: #fff;
        text-decoration: none;
        font-size: 19px;
        font-weight: 800;
    }

    .as-logo {
        width: 43px;
        height: 43px;
        border-radius: 12px;
        background: #e0f2ed;
        color: #08765f;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
    }

    .as-label {
        color: #b9ccdc;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.3px;
        padding: 0 12px;
        margin-bottom: 12px;
    }

    .as-menu {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .as-menu a, .as-logout {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 13px 14px;
        border-radius: 10px;
        color: #e0eaf2;
        text-decoration: none;
        font-size: 14px;
    }

    .as-menu a:hover, .as-logout:hover {
        background: rgba(255,255,255,.12);
        color: #fff;
    }

    .as-menu a.active {
        background: #e0f2ed;
        color: #08765f;
        font-weight: 700;
    }

    .as-bottom {
        margin-top: auto;
        padding-top: 25px;
    }

    .as-user {
        border-top: 1px solid rgba(255,255,255,.2);
        padding: 20px 8px 15px;
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .as-avatar {
        width: 39px;
        height: 39px;
        border-radius: 50%;
        background: #e0f2ed;
        color: #08765f;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
    }

    .as-logout {
        width: 100%;
        background: transparent;
        border: 0;
        color: #ffd2cd;
        text-align: left;
        cursor: pointer;
    }

    @media(max-width:850px) {
        .admin-sidebar {
            width: 100%;
            min-width: 100%;
            min-height: auto;
            padding: 15px;
        }

        .as-brand {
            padding: 0 5px 15px;
        }

        .as-label, .as-bottom {
            display: none;
        }

        .as-menu {
            flex-direction: row;
            overflow-x: auto;
        }

        .as-menu a {
            white-space: nowrap;
        }
    }
</style>

<aside class="admin-sidebar">
    <a href="{{ route('admin.dashboard') }}" class="as-brand">
        <span class="as-logo">IM</span>
        <span>PEMASARAN IKAN MAJENE</span>
    </a>

    <div class="as-label">MENU ADMIN</div>

    <nav class="as-menu">
        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid"></i> Dashboard
        </a>

        <a href="{{ route('admin.pengguna.index') }}"
           class="{{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Kelola Pengguna
        </a>
    </nav>

    <div class="as-bottom">
        <div class="as-user">
            <div class="as-avatar">
                {{ strtoupper(substr(auth()->user()->nama ?? 'A', 0, 1)) }}
            </div>

            <div>
                <div>{{ auth()->user()->nama ?? 'Administrator' }}</div>
                <small>Administrator</small>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="as-logout">
                <i class="bi bi-box-arrow-left"></i> Keluar
            </button>
        </form>
    </div>
</aside>
