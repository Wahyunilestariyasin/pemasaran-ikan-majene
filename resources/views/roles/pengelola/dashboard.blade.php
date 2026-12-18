@extends('roles.layout')

@section('title', 'Dashboard Pengelola')
@section('body_class', 'pengelola-dashboard-body')

@push('styles')
<style>
    .pengelola-dashboard-body {
        background: #faf7f1 !important;
        color: #193540;
        font-family: 'Poppins', sans-serif;
    }

    .pd-dashboard-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 320px;
        gap: 30px;
        align-items: start;
    }

    .pd-main h1 {
        font-size: 34px;
        font-weight: 800;
        letter-spacing: -1px;
        margin: 0 0 32px;
        color: #193540;
    }

    .pd-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .pd-stat {
        background: #fff;
        border: 1px solid #e5ded3;
        border-radius: 16px;
        min-height: 150px;
        padding: 22px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .pd-stat-label {
        font-size: 15px;
        font-weight: 500;
        color: #65777d;
    }

    .pd-stat-value {
        font-size: 34px;
        line-height: 1.2;
        font-weight: 800;
        color: #08765f;
        letter-spacing: -.7px;
        overflow-wrap: anywhere;
    }

    .pd-section-title {
        font-size: 22px;
        font-weight: 800;
        margin: 30px 0 20px;
        color: #193540;
    }

    .pd-table-wrap {
        background: #fff;
        border: 1px solid #e5ded3;
        border-radius: 16px;
        padding: 0 18px;
        overflow: hidden;
    }

    .pd-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .pd-table th {
        font-size: 13px;
        font-weight: 700;
        color: #64767d;
        padding: 17px 8px 13px;
        text-align: left;
        white-space: nowrap;
    }

    .pd-table td {
        font-size: 14px;
        color: #213c47;
        padding: 16px 8px;
        border-top: 1px solid #e8e1d8;
        vertical-align: middle;
    }

    .pd-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 140px;
        padding: 8px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 700;
        text-align: center;
    }

    .pd-status-menunggu {
        background: #e7eff8;
        color: #3e6283;
    }

    .pd-status-dikonfirmasi,
    .pd-status-selesai {
        background: #e0f2ed;
        color: #08765f;
    }

    .pd-status-ditolak,
    .pd-status-dibatalkan,
    .pd-status-gagal {
        background: #fae7e3;
        color: #bd3024;
    }

    .pd-status-kedaluwarsa {
        background: #f4eedf;
        color: #8a6a21;
    }

    .pd-profile {
        background: #fff;
        border: 1px solid #e5ded3;
        border-radius: 18px;
        padding: 22px;
    }

    .pd-profile-top {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 8px;
    }

    .pd-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: #08765f;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        font-weight: 700;
        flex: none;
    }

    .pd-profile-name {
        font-size: 16px;
        font-weight: 800;
        line-height: 1.3;
        color: #193540;
    }

    .pd-role {
        display: inline-block;
        margin-top: 7px;
        background: #e1f2ed;
        color: #08765f;
        border-radius: 12px;
        padding: 6px 15px;
        font-size: 12px;
        font-weight: 700;
    }

    .pd-email {
        font-size: 13px;
        color: #65777d;
        margin: 8px 0 15px;
        overflow-wrap: anywhere;
    }

    .pd-profile-link {
        display: block;
        border-top: 1px solid #e8e1d8;
        padding: 12px 0;
        color: #263f49;
        text-decoration: none;
        font-size: 14px;
    }

    .pd-logout {
        border: 0;
        border-top: 1px solid #e8e1d8;
        background: transparent;
        width: 100%;
        padding: 12px 0 0;
        text-align: left;
        color: #c3261c;
        font-size: 14px;
        font-weight: 700;
    }

    .pd-empty {
        text-align: center;
        color: #718087;
        padding: 28px 10px !important;
    }

    @media(max-width: 1150px) {
        .pd-dashboard-grid {
            grid-template-columns: 1fr;
            gap: 25px;
        }

        .pd-profile {
            max-width: 100%;
        }
    }

    @media(max-width: 650px) {
        .pd-stats {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .pd-stat {
            min-height: 115px;
        }

        .pd-stat-value {
            font-size: 30px;
        }

        .pd-main h1 {
            font-size: 27px;
            margin-bottom: 22px;
        }

        .pd-table-scroll {
            overflow-x: auto;
        }

        .pd-table {
            min-width: 580px;
        }
    }
</style>
@endpush

@section('content')

<div class="pd-dashboard-grid">

    <section class="pd-main">

        <h1>Dashboard Pengelola</h1>

        <div class="pd-stats">

            <article class="pd-stat">
                <span class="pd-stat-label">Pesanan masuk</span>
                <strong class="pd-stat-value">
                    {{ $pesananMasuk }}
                </strong>
            </article>

            <article class="pd-stat">
                <span class="pd-stat-label">Total penjualan</span>
                <strong class="pd-stat-value">
                    Rp{{ number_format($totalPenjualan, 0, ',', '.') }}
                </strong>
            </article>

            <article class="pd-stat">
                <span class="pd-stat-label">Sisa stok</span>
                <strong class="pd-stat-value">
                    {{ rtrim(rtrim(number_format((float) $sisaStok, 2, ',', '.'), '0'), ',') }} kg
                </strong>
            </article>

        </div>

        <h2 class="pd-section-title">Pesanan terbaru</h2>

        <div class="pd-table-wrap pd-table-scroll">

            <table class="pd-table">

                <thead>
                    <tr>
                        <th>Pembeli</th>
                        <th>Ikan</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($pesanans as $pesanan)

                        @php
                            $statusClass = match ($pesanan->status_pesanan) {
                                'Menunggu Konfirmasi' => 'menunggu',
                                'Dikonfirmasi' => 'dikonfirmasi',
                                'Selesai' => 'selesai',
                                'Ditolak' => 'ditolak',
                                'Dibatalkan' => 'dibatalkan',
                                'Kedaluwarsa' => 'kedaluwarsa',
                                'Gagal' => 'gagal',
                                default => 'menunggu',
                            };
                        @endphp

                        <tr>
                            <td>
                                {{ $pesanan->pembeli?->nama ?? 'Pembeli tidak tersedia' }}
                            </td>

                            <td>
                                {{ $pesanan->ikan?->nama_ikan ?? 'Ikan tidak tersedia' }}
                            </td>

                            <td>
                                {{ rtrim(rtrim(number_format((float) $pesanan->jumlah_kg, 2, ',', '.'), '0'), ',') }} kg
                            </td>

                            <td>
                                <span class="pd-status pd-status-{{ $statusClass }}">
                                    {{ $pesanan->status_pesanan }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="pd-empty">
                                Belum ada pesanan masuk.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

    <aside class="pd-profile">

        @php
            $namaPengelola = auth()->user()->nama;

            $inisial = collect(
                preg_split('/\s+/', trim($namaPengelola))
            )->take(2)->map(
                fn ($bagian) => mb_substr($bagian, 0, 1)
            )->implode('');
        @endphp

        <div class="pd-profile-top">

            <div class="pd-avatar">
                {{ $inisial }}
            </div>

            <div>
                <div class="pd-profile-name">
                    {{ $namaPengelola }}
                </div>

                <span class="pd-role">
                    Pengelola
                </span>
            </div>

        </div>

        <div class="pd-email">
            {{ auth()->user()->email }}
        </div>

        <a href="{{ route('profile.edit') }}" class="pd-profile-link">
            Panel pengelola
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="pd-logout">
                Keluar
            </button>
        </form>

    </aside>

</div>

@endsection