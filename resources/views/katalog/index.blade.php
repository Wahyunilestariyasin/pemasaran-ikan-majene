
@extends('layouts.guest')

@section('title', 'Katalog Ikan')

@section('content')

<style>
    .catalog-page {
        min-height: 75vh;
        background: #fff;
        padding: 25px 0 60px;
    }

    .catalog-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .catalog-heading h1 {
        color: #203d49;
        font-size: 30px;
        font-weight: 800;
        margin: 0;
    }

    .catalog-updated {
        color: #78858a;
        font-size: 12px;
    }

    .catalog-search {
        display: flex;
        gap: 12px;
        margin-bottom: 22px;
    }

    .catalog-search input {
        flex: 1;
        min-width: 0;
        height: 45px;
        border: 1px solid #777;
        border-radius: 7px;
        padding: 0 12px;
        background: white;
        font-size: 14px;
    }

    .catalog-search button {
        width: 132px;
        border: none;
        border-radius: 7px;
        background: #3b5b7a;
        color: white;
        font-size: 14px;
        font-weight: 700;
    }

    .catalog-search button:hover {
        background: #29465f;
    }

    .catalog-grid {
        row-gap: 16px;
    }

    .catalog-grid > div {
        display: flex;
    }

    .fish-card {
        width: 100%;
        background: white;
        border: none;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 6px rgba(0,0,0,.04);
    }

    .fish-card-img {
        width: 100%;
        height: 120px;
        object-fit: cover;
    }

    .fish-card-placeholder {
        height: 120px;
    }

    .fish-card .card-body {
        padding: 10px 11px;
    }

    .fish-card-title {
        color: #203d49;
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .fish-card-location {
        color: #78858a;
        font-size: 11px;
        margin-bottom: 5px;
        min-height: 16px;
    }

    .fish-card-price {
        color: #3b5b7a;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 3px;
    }

    .fish-card-stock {
        color: #52636b;
        font-size: 11px;
        margin-bottom: 10px;
    }

    .fish-detail-btn {
        display: block;
        width: 100%;
        padding: 8px 5px;
        border-radius: 6px;
        background: #f16b50;
        color: white;
        text-align: center;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
    }

    .fish-detail-btn:hover {
        background: #db563e;
        color: white;
    }

    .catalog-search-result {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #e7f3f6;
    color: #3b5b7a;
    padding: 9px 18px;
    border-radius: 25px;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 16px;
    }

    .catalog-search-result a {
        color: #3b5b7a;
        text-decoration: none;
    }

    .catalog-empty {
        background: white;
        border-radius: 10px;
        min-height: 460px;
        width: 100%;
        padding: 45px 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center !important;
    }

    .catalog-empty-icon {
        width: 130px;
        height: 110px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
    }

    .empty-fish {
        position: relative;
        width: 105px;
        height: 75px;
        background: #cce8ed;
        border-radius: 50%;
    }

    .empty-fish::before {
        content: "";
        position: absolute;
        right: 22px;
        top: 25px;
        width: 12px;
        height: 12px;
        background: #203d49;
        border-radius: 50%;
        z-index: 2;
    }

    .empty-fish::after {
        content: "";
        position: absolute;
        left: -35px;
        top: 17px;
        width: 0;
        height: 0;
        border-top: 27px solid transparent;
        border-bottom: 27px solid transparent;
        border-right: 48px solid #cce8ed;
        transform: rotate(180deg);
    }

    .catalog-empty h5 {
        width: 100%;
        color: #203d49;
        font-size: 22px;
        font-weight: 800;
        text-align: center !important;
        margin: 0 0 12px;
    }

    .catalog-empty p {
        width: 100%;
        color: #78858a;
        font-size: 15px;
        text-align: center !important;
        margin: 0 0 45px;
    }

    .catalog-empty-btn {
        display: inline-block;
        background: #3b5b7a;
        color: white;
        text-decoration: none;
        padding: 13px 30px;
        min-width: 215px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
    }

    .catalog-empty-btn:hover {
        background: #29465f;
        color: white;
    }


    .catalog-empty-icon i {
        font-size: 85px;
        color: #cce8ed;
    }

    .catalog-empty h5 {
        color: #203d49;
        font-size: 22px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .catalog-empty p {
        color: #78858a;
        font-size: 15px;
        margin-bottom: 45px;
    }

    .catalog-empty-btn {
        display: inline-block;
        background: #3b5b7a;
        color: white;
        text-decoration: none;
        padding: 13px 30px;
        min-width: 215px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
    }

    .catalog-empty-btn:hover {
        background: #29465f;
        color: white;
    }

    @media (max-width: 767px) {
        .catalog-heading h1 {
            font-size: 24px;
        }

        .catalog-search button {
            width: 85px;
        }

        .fish-card-img,
        .fish-card-placeholder {
            height: 110px;
        }

        .fish-card-title {
            font-size: 13px;
        }

        .fish-card-price {
            font-size: 14px;
        }
    }


    .catalog-page {
        background: #fff;
    }


</style>

<section class="catalog-page">
    <div class="container">

        {{-- JUDUL KATALOG --}}
        <div class="catalog-heading">
            <h1>Katalog Ikan</h1>
            <span class="catalog-updated">
                Diperbarui otomatis
            </span>
        </div>

        {{-- PENCARIAN --}}
        <form action="{{ route('katalog') }}" method="GET" class="catalog-search">
            <input
                type="text"
                name="cari"
                value="{{ request('cari') }}"
                placeholder="Cari berdasarkan nama atau jenis ikan"
                aria-label="Cari ikan"
            >

            <button type="submit">
                Cari
            </button>
        </form>

        @if (request('cari'))
            <div class="catalog-search-result">
                Hasil untuk: {{ request('cari') }}

                <a href="{{ route('katalog') }}" aria-label="Hapus pencarian">
                    &times;
                </a>
            </div>
        @endif

        {{-- DAFTAR IKAN --}}
        <div class="row g-3 catalog-grid">
            @forelse ($ikans as $ikan)
                <div class="col-6 col-lg-3">
                    @include('partials.kartu-ikan', [
                        'ikan' => $ikan,
                        'mode' => 'guest'
                    ])
                </div>
            @empty
                <div class="col-12">
                    <div class="catalog-empty">

                        <div class="catalog-empty-icon">
                            <div class="empty-fish"></div>
                        </div>

                        <h5>Ikan yang kamu cari tidak tersedia</h5>

                        <p>
                            Coba kata kunci lain, atau lihat semua ikan
                            yang tersedia hari ini.
                        </p>

                        <a href="{{ route('katalog') }}" class="catalog-empty-btn">
                            Lihat semua ikan
                        </a>

                    </div>
                </div>
            @endforelse

        </div>

        {{-- PAGINATION --}}
        <div>
            {{ $ikans->links() }}
        </div>

    </div>
</section>


{{-- CARA MEMESAN, SAMA SEPERTI BERANDA --}}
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


@endsection

@push('scripts')
    @include('partials.refresh-katalog')
@endpush
