{{-- Beranda (landing page) khusus guest — bukan katalog. Katalog ada di route 'katalog'. --}}
@extends('layouts.guest')
@section('title', 'Beranda')
@section('content')

    <!-- HERO / BAGIAN UTAMA -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-8">

                    <span class="badge bg-info text-dark mb-3">
                        Sistem Informasi Pemasaran Ikan
                    </span>

                    <h1>
                        Temukan Informasi Ikan Segar dari Pesisir Majene
                    </h1>

                    <p class="mt-3">
                        Dapatkan informasi ketersediaan ikan, harga,
                        stok, dan lokasi titik kumpul dalam satu platform.
                        Memudahkan pembeli menemukan informasi ikan
                        dan membantu pengelola memasarkan hasil tangkapan.
                    </p>

                    <div class="mt-4">
                        <a href="{{ route('katalog') }}" class="btn btn-hero">
                            Lihat Katalog Ikan
                            <i class="bi bi-arrow-right"></i>
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline-light ms-2">Login</a>
                    </div>

                </div>

            </div>
        </div>
    </section>




    <!-- TENTANG SISTEM -->
    <section id="tentang" class="py-5">
        <div class="container">

            <div class="text-center mb-5">
                <h2 class="section-title">Tentang Sistem</h2>

                <p class="text-muted">
                    Mengenal Sistem Informasi Pemasaran Ikan Pesisir Majene
                </p>
            </div>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="info-card">

                        <div class="info-icon">
                            <i class="bi bi-fish"></i>
                        </div>

                        <h5>Informasi Ikan</h5>

                        <p class="text-muted">
                            Menyediakan informasi jenis ikan, foto,
                            harga, dan ketersediaan stok ikan.
                        </p>

                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-card">

                        <div class="info-icon">
                            <i class="bi bi-search"></i>
                        </div>

                        <h5>Pencarian Ikan</h5>

                        <p class="text-muted">
                            Membantu pembeli mencari informasi ikan
                            berdasarkan nama atau jenis ikan.
                        </p>

                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-card">

                        <div class="info-icon">
                            <i class="bi bi-cart-check"></i>
                        </div>

                        <h5>Pemesanan Ikan</h5>

                        <p class="text-muted">
                            Memudahkan pembeli melakukan pemesanan
                            dan memantau status pesanannya.
                        </p>

                    </div>
                </div>

            </div>
        </div>
    </section>



    <!-- AJAKAN -->
    <section class="py-5 bg-light">
        <div class="container text-center">
            <h3 class="section-title">Siap memesan ikan segar?</h3>
            <p class="text-muted">Daftar sebagai pembeli untuk memesan, atau sebagai pengelola untuk memasarkan hasil
                tangkapan.</p>
            <a href="{{ route('register') }}" class="btn btn-login">Daftar Pembeli</a>
            <a href="{{ route('register.pengelola') }}" class="btn btn-outline-primary ms-2">Daftar Pengelola</a>
        </div>
    </section>

@endsection
