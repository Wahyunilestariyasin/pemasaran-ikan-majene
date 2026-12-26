@extends('roles.layout')

@section('title', 'Dashboard Pembeli')
@section('body_class', 'page-dashboard-pembeli')

@section('content')
<div class="buyer-dashboard">

    <section class="buyer-hero">
        <div class="buyer-hero-text">
            <h1>Halo, {{ Auth::user()->nama }}</h1>
            <p>Ada ikan segar hari ini dari kelompok nelayan Majene.</p>

            <a href="{{ route('pembeli.katalog') }}" class="buyer-search-button">
                Cari Ikan
            </a>
        </div>

        <div class="buyer-hero-image">
            @if (file_exists(public_path('images/foto-nelayan-majene.jpeg')))
                <img src="{{ asset('images/foto-nelayan-majene.jpeg') }}" alt="Nelayan pesisir Majene">
            @else
                <div class="buyer-image-placeholder">
                    <i class="bi bi-water"></i>
                    <span>Nelayan Pesisir Majene</span>
                </div>
            @endif
        </div>
    </section>

    <section class="buyer-steps">
        <article class="buyer-step-card">
            <h2>Pilih</h2>
            <p>Pilih ikan segar hasil tangkapan pagi ini.</p>
        </article>

        <article class="buyer-step-card">
            <h2>Pesan</h2>
            <p>Pesan langsung dari kelompok nelayan pesisir Majene.</p>
        </article>

        <article class="buyer-step-card">
            <h2>Ambil</h2>
            <p>Ambil pesanan Anda di titik kumpul yang tersedia.</p>
        </article>
    </section>

</div>
@endsection
