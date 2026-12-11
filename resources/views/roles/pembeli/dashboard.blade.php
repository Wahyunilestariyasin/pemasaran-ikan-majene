@extends('roles.layout')
@section('title', 'Dashboard Pembeli')
@section('body_class', 'page-dashboard-pembeli')
@section('content')


    <!-- WELCOME -->
    <section class="welcome-card">
        <div class="row align-items-center">
            <div class="col-md-9">
                <h3 class="fw-bold">
                    Selamat datang, {{ Auth::user()->nama }}!
                </h3>

                <p class="mb-4">
                    Temukan informasi ikan segar dari nelayan pesisir Majene.
                    Lihat ketersediaan, harga, dan lakukan pemesanan dengan mudah.
                </p>

                <a href="{{ route('pembeli.katalog') }}" class="btn-main">
                    <i class="bi bi-search me-2"></i>
                    Jelajahi Katalog Ikan
                </a>
            </div>

            <div class="col-md-3 text-center">
                <i class="bi bi-water welcome-icon"></i>
            </div>
        </div>
    </section>

    <!-- RINGKASAN AKTIVITAS -->
    <h5 class="fw-bold mb-3">Ringkasan Aktivitas</h5>

    <div class="row g-3 mb-4">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-cart-check"></i>
                </div>
                <small class="text-muted">Total Pesanan</small>
                <h3 class="fw-bold mt-2">{{ $totalPesanan }}</h3>
                <small class="text-muted">Seluruh pesanan</small>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-clock-history"></i>
                </div>
                <small class="text-muted">Menunggu Konfirmasi</small>
                <h3 class="fw-bold mt-2">{{ $menungguKonfirmasi }}</h3>
                <small class="text-muted">Menunggu respons Pengelola</small>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-check-circle"></i>
                </div>
                <small class="text-muted">Pesanan Selesai</small>
                <h3 class="fw-bold mt-2">{{ $pesananSelesai }}</h3>
                <small class="text-muted">Transaksi selesai</small>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-person"></i>
                </div>
                <small class="text-muted">Jenis Akun</small>
                <h6 class="fw-bold mt-3 text-primary">
                    {{ ucfirst(Auth::user()->role) }}
                </h6>
                <small class="text-muted">Akun pengguna</small>
            </div>
        </div>

    </div>

    <!-- PESANAN TERBARU -->
    <div class="row g-3 mb-4">

        <div class="col-lg-8" id="pesanan">
            <div class="content-card">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Pesanan Terbaru</h5>
                    <span class="text-muted small">Aktivitas pesanan</span>
                </div>

                @forelse($pesanans as $pesanan)
                    <div class="d-flex justify-content-between align-items-center border-bottom py-3">
                        <div><strong>{{ $pesanan->ikan->nama_ikan }}</strong><br><small
                                class="text-muted">{{ $pesanan->tanggal_pesanan->format('d/m/Y H:i') }} ·
                                {{ $pesanan->jumlah_kg }} kg</small></div>
                        <div class="text-end"><span
                                class="badge bg-{{ in_array($pesanan->status_pesanan, ['Selesai', 'Dikonfirmasi']) ? 'success' : (in_array($pesanan->status_pesanan, ['Menunggu Konfirmasi']) ? 'warning text-dark' : 'danger') }}">{{ $pesanan->status_pesanan }}</span><br><a
                                class="small" href="{{ route('pembeli.pesanan.show', $pesanan) }}">Detail</a></div>
                    </div>
                @empty
                    <div class="text-center py-5"><i class="bi bi-receipt empty-icon"></i>
                        <h6 class="fw-bold mt-3">Belum ada pesanan</h6>
                        <p class="text-muted small">Pesanan yang kamu buat akan ditampilkan di sini.</p><a
                            href="{{ route('pembeli.katalog') }}" class="btn btn-primary btn-sm">Cari Ikan</a>
                    </div>
                @endforelse
                <a href="{{ route('pembeli.riwayat') }}" class="btn btn-outline-primary btn-sm mt-3">Lihat semua
                    riwayat</a>

            </div>
        </div>

        <!-- INFORMASI -->
        <div class="col-lg-4">
            <div class="content-card">

                <h5 class="fw-bold mb-3">Informasi Sistem</h5>

                <div class="d-flex gap-3 mb-3">
                    <i class="bi bi-info-circle text-primary fs-4"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Pemesanan Ikan</h6>
                        <small class="text-muted">
                            Pembeli dapat memesan ikan setelah login.
                        </small>
                    </div>
                </div>

                <hr>

                <div class="d-flex gap-3 mb-3">
                    <i class="bi bi-hourglass-split text-warning fs-4"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Konfirmasi Pesanan</h6>
                        <small class="text-muted">
                            Pengelola memiliki batas waktu 1 jam untuk mengonfirmasi pesanan.
                        </small>
                    </div>
                </div>

                <hr>

                <div class="d-flex gap-3">
                    <i class="bi bi-whatsapp text-success fs-4"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Kontak Pengelola</h6>
                        <small class="text-muted">
                            Informasi WhatsApp ditampilkan setelah pesanan dikonfirmasi.
                        </small>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <!-- PROFIL -->
    <div class="content-card mb-4" id="profil">
        <h5 class="fw-bold mb-3">Informasi Akun</h5>

        <div class="row">
            <div class="col-md-4 mb-3">
                <small class="text-muted">Nama Pengguna</small>
                <p class="fw-semibold">{{ Auth::user()->nama }}</p>
            </div>

            <div class="col-md-4 mb-3">
                <small class="text-muted">Email</small>
                <p class="fw-semibold">{{ Auth::user()->email }}</p>
            </div>

            <div class="col-md-4 mb-3">
                <small class="text-muted">Status Akun</small>
                <p class="fw-semibold text-success">
                    {{ ucfirst(Auth::user()->status_akun) }}
                </p>
            </div>
        </div>
    </div>

@endsection
