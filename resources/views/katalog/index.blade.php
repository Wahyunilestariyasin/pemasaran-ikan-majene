@extends('layouts.guest')
@section('title', 'Katalog Ikan')
@section('content')
    <section class="catalog-section">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="section-title">Katalog Ikan</h2>
                <p class="text-muted">Lihat informasi ikan yang tersedia di wilayah pemasaran Pesisir Majene.</p>
            </div>

            <div class="alert alert-info d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span><i class="bi bi-info-circle"></i> Anda melihat katalog sebagai pengunjung. Login sebagai pembeli untuk
                    memesan ikan.</span>
                <span class="d-flex gap-2">
                    <a href="{{ route('login') }}" class="btn btn-sm btn-login">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-sm btn-register">Daftar Pembeli</a>
                </span>
            </div>

            @include('partials.filter-katalog', ['action' => route('katalog')])

            <div class="row g-4">
                @forelse ($ikans as $ikan)
                    <div class="col-md-6 col-lg-4">@include('partials.kartu-ikan', ['ikan' => $ikan, 'mode' => 'guest'])</div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5">
                            <i class="bi bi-water text-secondary icon-3rem"></i>
                            <h5 class="mt-3">Belum Ada Informasi Ikan</h5>
                            <p class="text-muted">
                                @if (request('cari'))
                                    Ikan dengan kata kunci "{{ request('cari') }}" tidak ditemukan.
                                @else
                                    Informasi ikan yang tersedia akan ditampilkan di sini.
                                @endif
                            </p>
                        </div>
                    </div>
                @endforelse
            </div>
            <div class="mt-4">{{ $ikans->links() }}</div>
        </div>
    </section>
@endsection
@push('scripts')
    @include('partials.refresh-katalog')
@endpush
