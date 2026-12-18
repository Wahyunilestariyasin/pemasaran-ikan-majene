@extends('layouts.guest')

@section('title', 'Pilih Peran')

@section('content')

<style>
    .role-page {
        background: #faf7f2;
        min-height: 580px;
        padding: 65px 0 100px;
    }

    .role-heading h1 {
        color: #203d49;
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .role-heading p {
        color: #78858a;
        font-size: 16px;
        margin-bottom: 25px;
    }

    .role-card {
        height: 100%;
        min-height: 305px;
        padding: 32px 25px 24px;
        border: 1px solid #a9a9a9;
        border-radius: 12px;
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
        border: 1px solid #263d48;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #1496a5;
        font-size: 25px;
        margin-bottom: 24px;
    }

    .manager .role-icon {
        background: #1496a5;
        border: none;
        color: white;
    }

    .role-card h2 {
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 7px;
        color: #174454;
    }

    .role-card.manager h2 {
        color: white;
    }

    .role-card p {
        color: #78858a;
        font-size: 16px;
        line-height: 1.6;
        margin-bottom: 18px;
        min-height: 58px;
    }

    .role-card.manager p {
        color: #d6e1e8;
    }

    .role-button {
        display: inline-block;
        width: fit-content;
        padding: 12px 20px;
    background: #3b5b7a;
    color: white;
    border-radius: 7px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 700;
    margin-top: 0;
    }

    .role-button:hover {
        background: #29465f;
        color: white;
        transform: translateY(-8px);
    }

    .manager .role-button {
        background: #1496a5;
    }

    .manager .role-button:hover {
        background: #087b89;
    }

    .role-register {
        display: block;
        margin-top: 12px;
        font-size: 12px;
        font-weight: 600;
        color: #3b5b7a;
        text-decoration: none;
    }

    .manager .role-register {
        color: #c8e4eb;
    }

    .role-register:hover {
        text-decoration: underline;
    }

    @media (max-width: 767px) {
        .role-page {
            padding: 40px 0 65px;
        }

        .role-heading h1 {
            font-size: 27px;
        }

        .role-card {
            min-height: 290px;
        }
    }
</style>

<section class="role-page">
    <div class="container">

        <div class="role-heading">
            <h1>Pilih peran Anda</h1>
            <p>Setiap peran punya tampilan sendiri sesuai kebutuhannya.</p>
        </div>

        <div class="row g-4">

            {{-- KARTU PEMBELI --}}
            <div class="col-md-6">
                <div class="role-card">

                    <div class="role-icon">
                        <i class="bi bi-bag-fill"></i>
                    </div>

                    <h2>Saya Pembeli</h2>

                    <p>
                        Cari ikan segar, lihat harga dan stok,
                        lalu pesan langsung.
                    </p>

                    <a href="{{ route('register') }}" class="role-button">
                        Daftar sebagai Pembeli
                    </a>

                </div>
            </div>

            {{-- KARTU PENGELOLA --}}
            <div class="col-md-6">
                <div class="role-card manager">

                    <div class="role-icon">
                        <i class="bi bi-shop"></i>
                    </div>

                    <h2>Saya Pengelola</h2>

                    <p>
                        Kelola data ikan, nelayan, stok, harga,
                        dan pesanan kelompok nelayan Anda.
                    </p>

                    <a href="{{ route('register.pengelola') }}" class="role-button">
                        Daftar sebagai Pengelola
                    </a>
                    <a class="role-register" style="pointer-events: none;">
                        Perlu persetujuan Admin
                    </a>

                </div>
            </div>

        </div>
    </div>
</section>

@endsection
