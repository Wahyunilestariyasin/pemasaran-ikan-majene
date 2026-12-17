@extends('layouts.guest')

@section('title', 'Beranda')

@section('content')

<style>
    /* Navbar mandiri: tidak memakai collapse Bootstrap, jadi selalu tampil */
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

    /* Layar kecil: logo + tombol di baris atas, menu dan pencarian di baris bawah */
    @media (max-width: 767px) {
        .hn-actions { margin-left: auto; }
        .hn-links { order: 3; width: 100%; margin: 0; }
        .hn-search { order: 4; width: 100%; }
        .hn-search input { flex: 1; width: auto; }
    }
</style>

{{-- NAVBAR KHUSUS BERANDA --}}
<header class="hn-navbar">
    <div class="hn-inner">
        <a class="hn-brand" href="{{ route('home') }}">
            <span class="hn-logo">IM</span>
            <span>Ikan Majene</span>
        </a>

        <ul class="hn-links">
            <li><a class="active" href="{{ route('home') }}">Beranda</a></li>
            <li><a href="{{ route('katalog') }}">Katalog Ikan</a></li>
        </ul>

        <form action="{{ route('katalog') }}" method="GET" class="hn-search">
            <input type="text" name="cari" placeholder="Cari ikan" aria-label="Cari ikan">
            <button type="submit" aria-label="Cari"><i class="bi bi-search"></i></button>
        </form>

        <div class="hn-actions">
            <a href="{{ route('login') }}" class="hn-btn hn-login">Masuk</a>
            <a href="{{ route('register') }}" class="hn-btn hn-register">Daftar</a>
        </div>
    </div>
</header>

{{-- HERO --}}
<section class="home-hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="hero-label">
                    <i class="bi bi-water"></i> Hasil Laut Pesisir Majene
                </span>

                <h1>
                    Ikan Segar Langsung dari
                    <span>Nelayan Majene</span>
                </h1>

                <p>
                    Temukan berbagai hasil tangkapan nelayan lokal.
                    Lihat informasi ikan, harga, stok, dan lokasi
                    pengambilan dengan mudah.
                </p>

                <form action="{{ route('katalog') }}" method="GET"
                    class="home-search">
                    <i class="bi bi-search"></i>
                    <input type="text" name="cari"
                        placeholder="Cari nama ikan..."
                        aria-label="Cari nama ikan">
                    <button type="submit">Cari Ikan</button>
                </form>

                <div class="hero-note">
                    <i class="bi bi-check-circle-fill"></i>
                    Mendukung pemasaran hasil tangkapan nelayan lokal
                </div>
            </div>

            <div class="col-lg-6">
                <div class="hero-image-wrapper">
                    <img src="{{ asset('images/foto-nelayan-majene.png') }}"
                        alt="Nelayan pesisir Majene sedang melaut">
                    <div class="image-caption">
                        <i class="bi bi-geo-alt-fill"></i>
                        Pesisir Majene, Sulawesi Barat
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ALUR PEMESANAN --}}
<section class="home-steps">
    <div class="container">
        <div class="text-center steps-heading">
            <span>MUDAH DAN PRAKTIS</span>
            <h2>Bagaimana Cara Memesan?</h2>
            <p>Tiga langkah mudah untuk mendapatkan ikan segar.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="step-card">
                    <div class="step-icon">
                        <i class="bi bi-search"></i>
                    </div>
                    <h4>01. Pilih</h4>
                    <p>
                        Cari dan pilih ikan yang tersedia berdasarkan
                        jenis, harga, dan stok.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="step-card">
                    <div class="step-icon">
                        <i class="bi bi-cart-check"></i>
                    </div>
                    <h4>02. Pesan</h4>
                    <p>
                        Lakukan pemesanan ikan melalui sistem
                        dengan informasi yang jelas.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="step-card">
                    <div class="step-icon">
                        <i class="bi bi-basket"></i>
                    </div>
                    <h4>03. Ambil</h4>
                    <p>
                        Ambil pesanan di lokasi titik kumpul
                        sesuai informasi dari pengelola.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- BAGIAN BAWAH --}}
<section class="home-bottom">
    <div class="container text-center">
        <h2>Jelajahi Hasil Laut Majene</h2>
        <p>
            Temukan informasi ikan segar dan dukung hasil tangkapan
            nelayan lokal.
        </p>
        <a href="{{ route('katalog') }}" class="btn home-bottom-button">
            Lihat Katalog Ikan <i class="bi bi-arrow-right"></i>
        </a>
    </div>
</section>

@endsection