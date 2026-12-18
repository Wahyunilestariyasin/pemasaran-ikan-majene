
@extends('roles.layout')

@section('title', 'Dashboard Admin')
@section('body_class', 'admin-dashboard-page')

@push('styles')
<style>
    .admin-dashboard-page {
        background: #f5f7fb !important;
    }

    .admin-dashboard {
        max-width: 1250px;
        margin: 0 auto;
    }

    .admin-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 26px;
    }

    .admin-heading h1 {
        font-size: 27px;
        font-weight: 800;
        color: #203247;
        margin: 0 0 6px;
    }

    .admin-heading p {
        color: #718096;
        margin: 0;
    }

    .admin-section-title {
        color: #26384d;
        font-size: 16px;
        font-weight: 750;
        margin: 26px 0 14px;
    }

    .admin-stat-card {
        height: 100%;
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 5px 18px rgba(31,54,80,.04);
    }

    .admin-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .admin-stat-label {
        color: #718096;
        font-size: 13px;
        font-weight: 600;
    }

    .admin-stat-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 19px;
    }

    .admin-stat-value {
        color: #203247;
        font-size: 29px;
        font-weight: 800;
        margin-top: 13px;
        line-height: 1.2;
    }

    .admin-stat-note {
        color: #8a96a5;
        font-size: 12px;
        margin-top: 7px;
    }

    /* Kartu pendapatan: putih seperti kartu lainnya */
    .admin-income-card {
        height: 100%;
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 16px;
        color: #203247;
        padding: 24px;
        box-shadow: 0 5px 18px rgba(31,54,80,.04);
    }

    .admin-income-card .label {
        color: #718096;
        font-size: 14px;
        font-weight: 600;
    }

    .admin-income-card .amount {
        color: #203247;
        font-size: 32px;
        font-weight: 800;
        margin-top: 12px;
    }

    .admin-income-card .note {
        color: #8a96a5;
        font-size: 12px;
        margin-top: 8px;
        line-height: 1.7;
    }

    .admin-info-card {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 16px;
        padding: 20px;
        height: 100%;
        box-shadow: 0 5px 18px rgba(31,54,80,.04);
    }

    .admin-info-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 11px 0;
        border-bottom: 1px solid #eef1f5;
        font-size: 13px;
    }

    .admin-info-row:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .admin-info-row span:first-child {
        color: #64748b;
    }

    .admin-info-row strong {
        color: #26384d;
    }

    @media(max-width:576px) {
        .admin-heading h1 {
            font-size: 23px;
        }

        .admin-stat-value {
            font-size: 25px;
        }

        .admin-income-card .amount {
            font-size: 27px;
        }
    }
</style>
@endpush

@section('content')
<div class="admin-dashboard">

    <div class="admin-heading">
        <div>
            <h1>Dashboard Admin</h1>
            <p>Ringkasan aktivitas dan transaksi Sistem Informasi Pemasaran Ikan.</p>
        </div>

        <a class="btn btn-outline-primary btn-sm"
           href="{{ route('admin.pengguna.index') }}">
            <i class="bi bi-people me-1"></i> Kelola Pengguna
        </a>
    </div>

    <h2 class="admin-section-title">Ringkasan umum</h2>

    <div class="row g-3">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="admin-stat-top">
                    <span class="admin-stat-label">Pengguna Aktif</span>
                    <span class="admin-stat-icon" style="background:#e8f1ff;color:#3976c5">
                        <i class="bi bi-people"></i>
                    </span>
                </div>
                <div class="admin-stat-value">
                    {{ number_format($penggunaAktif, 0, ',', '.') }}
                </div>
                <div class="admin-stat-note">Akun dengan status aktif</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="admin-stat-top">
                    <span class="admin-stat-label">Total Pesanan</span>
                    <span class="admin-stat-icon" style="background:#f0eaff;color:#7953bd">
                        <i class="bi bi-receipt"></i>
                    </span>
                </div>
                <div class="admin-stat-value">
                    {{ number_format($totalPesanan, 0, ',', '.') }}
                </div>
                <div class="admin-stat-note">Seluruh status pesanan</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="admin-stat-top">
                    <span class="admin-stat-label">Pengelola Menunggu</span>
                    <span class="admin-stat-icon" style="background:#fff4df;color:#c58a22">
                        <i class="bi bi-person-clock"></i>
                    </span>
                </div>
                <div class="admin-stat-value">
                    {{ number_format($menunggu, 0, ',', '.') }}
                </div>
                <div class="admin-stat-note">Menunggu persetujuan Admin</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="admin-stat-top">
                    <span class="admin-stat-label">Pesanan Selesai</span>
                    <span class="admin-stat-icon" style="background:#e4f6ee;color:#219568">
                        <i class="bi bi-check-circle"></i>
                    </span>
                </div>
                <div class="admin-stat-value">
                    {{ number_format($pesananSelesai, 0, ',', '.') }}
                </div>
                <div class="admin-stat-note">Sudah selesai diproses</div>
            </div>
        </div>

    </div>

    <h2 class="admin-section-title">Rincian status pesanan</h2>

    <div class="row g-3">

        <div class="col-12 col-md-5">
            <div class="admin-info-card">
                <div class="fw-bold mb-2" style="color:#26384d">
                    Jumlah pesanan per status
                </div>

                <div class="admin-info-row">
                    <span><i class="bi bi-hourglass-split text-warning me-2"></i>Menunggu Konfirmasi</span>
                    <strong>{{ number_format($pesananMenunggu, 0, ',', '.') }}</strong>
                </div>

                <div class="admin-info-row">
                    <span><i class="bi bi-check2-circle text-primary me-2"></i>Dikonfirmasi</span>
                    <strong>{{ number_format($pesananDikonfirmasi, 0, ',', '.') }}</strong>
                </div>

                <div class="admin-info-row">
                    <span><i class="bi bi-check-circle-fill text-success me-2"></i>Selesai</span>
                    <strong>{{ number_format($pesananSelesai, 0, ',', '.') }}</strong>
                </div>

                <div class="admin-info-row">
                    <span><i class="bi bi-x-circle text-danger me-2"></i>Dibatalkan / gagal / ditolak / kedaluwarsa</span>
                    <strong>{{ number_format($pesananDibatalkan, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-7">
            <div class="admin-income-card">
                <div class="label">
                    <i class="bi bi-wallet2 me-2"></i>Total Pendapatan
                </div>

                <div class="amount">
                    Rp{{ number_format($totalPendapatan, 0, ',', '.') }}
                </div>

                <div class="note">
                    Hanya menjumlahkan nilai pesanan dengan status
                    <strong>Selesai</strong>. Status menunggu, dikonfirmasi,
                    dibatalkan, ditolak, kedaluwarsa, dan gagal tidak dihitung
                    sebagai pendapatan.
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
