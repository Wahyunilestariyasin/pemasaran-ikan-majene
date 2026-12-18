
@extends('layouts.guest')

@section('title', 'Pilih Peran untuk Masuk')

@section('content')

<style>
    .role-page {
        background: #faf7f2;
        min-height: 580px;
        padding: 65px 0 100px;
    }

    .role-container {
        max-width: 1140px;
        margin: auto;
        padding: 0 15px;
    }

    .role-heading {
        margin-bottom: 24px;
    }

    .role-heading h2 {
        color: #173943;
        font-size: 30px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .role-heading p {
        color: #758087;
        font-size: 16px;
        margin: 0;
    }

    .role-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 22px;
    }

    .role-card {
        min-height: 308px;
        padding: 32px 25px 22px;
        border: 1px solid #777;
        border-radius: 11px;
        background: #fff;
        display: flex;
        flex-direction: column;
    }

    .role-card.manager {
        background: #3b5b7a;
        border-color: #3b5b7a;
        color: #fff;
    }

    .role-icon {
        width: 62px;
        height: 62px;
        border: 1px solid #173943;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 23px;
        color: #1199a8;
        font-size: 25px;
    }

    .role-card.manager .role-icon {
        background: #1199a8;
        border-color: #1199a8;
        color: #fff;
    }

    .role-card h3 {
        color: #173943;
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .role-card.manager h3 {
        color: #fff;
    }

    .role-card p {
        color: #758087;
        font-size: 16px;
        line-height: 1.6;
        margin-bottom: 18px;
    }

    .role-card.manager p {
        color: #dce7ef;
    }

    .role-button {
        display: inline-block;
        width: fit-content;
        padding: 13px 21px;
        background: #3b5b7a;
        color: #fff;
        border-radius: 7px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        transition: 0.2s;
    }

    .role-button:hover {
        background: #29445f;
        color: #fff;
    }

    .role-card.manager .role-button {
        background: #1199a8;
    }

    .role-card.manager .role-button:hover {
        background: #087d8b;
        color: #fff;
    }

    .role-register {
        display: inline-block;
        margin-top: 11px;
        color: #3b5b7a;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
    }

    .role-register:hover {
        text-decoration: underline;
    }

    .role-card.manager .role-register {
        color: #c1e2e6;
    }

    @media (max-width: 767px) {
        .role-page {
            padding: 40px 0 65px;
        }

        .role-grid {
            grid-template-columns: 1fr;
        }

        .role-heading h2 {
            font-size: 25px;
        }

        .role-card {
            min-height: auto;
        }
    }
</style>

<section class="role-page">
    <div class="role-container">

        <div class="role-heading">
            <h2>Pilih peran Anda</h2>
            <p>Setiap peran punya tampilan sendiri sesuai kebutuhannya.</p>
        </div>

        <div class="role-grid">

            {{-- KARTU PEMBELI --}}
            <div class="role-card">

                <div class="role-icon">
                    <i class="bi bi-person-fill"></i>
                </div>

                <h3>Saya Pembeli</h3>

                <p>
                    Cari ikan segar, lihat harga dan stok,
                    lalu pesan langsung.
                </p>

                <a href="{{ route('login') }}" class="role-button">
                    Masuk sebagai Pembeli
                </a>

                <a href="{{ route('register') }}" class="role-register">
                    Belum punya akun? Daftar sebagai Pembeli
                </a>

            </div>

            {{-- KARTU PENGELOLA --}}
            <div class="role-card manager">

                <div class="role-icon">
                    <i class="bi bi-shop"></i>
                </div>

                <h3>Saya Pengelola</h3>

                <p>
                    Kelola data ikan, nelayan, stok, harga,
                    dan pesanan kelompok nelayan Anda.
                </p>

                <a href="{{ route('login.pengelola') }}" class="role-button">
                    Masuk sebagai Pengelola
                </a>

                <a href="{{ route('register.pengelola') }}" class="role-register">
                    Daftar sebagai Pengelola (perlu persetujuan Admin)
                </a>

            </div>

        </div>
    </div>
</section>

@endsection
