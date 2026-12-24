@extends('layouts.guest')

@section('title', 'Beranda')

@section('content')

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
                    <img src="{{ asset('images/foto-nelayan-majene.jpeg') }}"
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