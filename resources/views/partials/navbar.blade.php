
<style>
    .hn-navbar {
        background: linear-gradient(90deg, #cbf0ef, #afc3de);
        padding: 10px 0;
        position: relative;
        z-index: 10;
    }
    .hn-inner {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px 24px;
        max-width: 1140px;
        margin: 0 auto;
        padding: 0 15px;
    }
    .hn-brand {
        display: flex;
        align-items: center;
        gap: 9px;
        font-weight: 700;
        font-size: 17px;
        color: #3b5b7a;
        text-decoration: none;
    }
    .hn-logo {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        background: #3b5b7a;
        color: #fff;
        font-size: 10px;
    }
    .hn-links {
        display: flex;
        align-items: center;
        gap: 22px;
        margin: 0 auto 0 0;
        padding: 0;
        list-style: none;
    }
    .hn-links a {
        font-size: 13px;
        font-weight: 500;
        color: #111;
        text-decoration: none;
    }
    .hn-links a.active {
        color: #3b5b7a;
        font-weight: 600;
    }
    .hn-search {
        display: flex;
        align-items: center;
        border: 1px solid #6f8797;
        border-radius: 6px;
        padding: 3px 10px;
    }
    .hn-search input {
        border: 0;
        outline: 0;
        background: transparent;
        font-size: 12px;
        width: 150px;
    }
    .hn-search button {
        border: 0;
        background: transparent;
        padding: 0;
        color: #526b7a;
    }
    .hn-actions {
        display: flex;
        gap: 8px;
    }
    .hn-btn {
        font-size: 12px;
        font-weight: 600;
        padding: 6px 22px;
        border-radius: 6px;
        text-decoration: none;
        display: inline-block;
    }
    .hn-login {
        background: #e8f2f6;
        color: #17303a;
    }
    .hn-register {
        background: #3b5b7a;
        color: #fff;
    }
    @media (max-width: 767px) {
        .hn-actions { margin-left: auto; }
        .hn-links { order: 3; width: 100%; margin: 0; }
        .hn-search { order: 4; width: 100%; }
        .hn-search input { flex: 1; width: auto; }
    }
</style>

<header class="hn-navbar">
    <div class="hn-inner">
        <a class="hn-brand" href="{{ route('home') }}">
            <span class="hn-logo">IM</span>
            <span>Ikan Majene</span>
        </a>

        <ul class="hn-links">
            <li>
                <a class="{{ request()->routeIs('home') ? 'active' : '' }}"
                   href="{{ route('home') }}">Beranda</a>
            </li>
            <li>
                <a class="{{ request()->routeIs('katalog') ? 'active' : '' }}"
                   href="{{ route('katalog') }}">Katalog Ikan</a>
            </li>
        </ul>

        <form action="{{ route('katalog') }}" method="GET" class="hn-search">
            <input type="text" name="cari" placeholder="Cari ikan" aria-label="Cari ikan">
            <button type="submit" aria-label="Cari">
                <i class="bi bi-search"></i>
            </button>
        </form>

        <div class="hn-actions">
            <a href="{{ route('pilih-login') }}" class="hn-btn hn-login">Masuk</a>
            <a href="{{ route('pilih-peran') }}" class="hn-btn hn-register">Daftar</a>
        </div>
    </div>
</header>
