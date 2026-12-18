
@extends('roles.layout')

@section('title', 'Pesanan Masuk')

@section('content')

<style>
    .pesanan-page {
        color: #263b40;
    }

    .pesanan-heading {
        font-weight: 700;
        margin-bottom: 5px;
    }

    .pesanan-subtitle {
        color: #7b8b8e;
        font-size: 14px;
        margin-bottom: 25px;
    }

    .status-tabs {
        display: flex;
        gap: 9px;
        overflow-x: auto;
        padding-bottom: 14px;
        margin-bottom: 15px;
    }

    .status-tabs a {
        white-space: nowrap;
        text-decoration: none;
        padding: 9px 15px;
        border: 1px solid #dce6e5;
        border-radius: 9px;
        color: #617477;
        font-size: 13px;
        background: white;
    }

    .status-tabs a.active {
        background: #087f79;
        color: white;
        border-color: #087f79;
    }

    .status-tabs .count {
        margin-left: 5px;
        opacity: .8;
    }

    .pesanan-table-card {
        background: white;
        border: 1px solid #e6eceb;
        border-radius: 13px;
        overflow: hidden;
    }

    .pesanan-table {
        margin-bottom: 0;
        min-width: 1050px;
    }

    .pesanan-table thead th {
        background: #f5f8f7;
        color: #657678;
        font-size: 12px;
        font-weight: 700;
        padding: 15px 13px;
        white-space: nowrap;
        border-bottom: 1px solid #e6eceb;
    }

    .pesanan-table tbody td {
        padding: 15px 13px;
        font-size: 13px;
        vertical-align: middle;
        border-color: #edf1f0;
    }

    .order-number {
        font-weight: 700;
        color: #087f79;
    }

    .buyer-name {
        font-weight: 600;
        color: #34494c;
    }

    .muted-small {
        color: #89999a;
        font-size: 11px;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-menunggu {
        background: #fff4d9;
        color: #a66b00;
    }

    .status-dikonfirmasi,
    .status-selesai {
        background: #e1f5eb;
        color: #18834d;
    }

    .status-ditolak,
    .status-gagal {
        background: #fde8e7;
        color: #c0443e;
    }

    .status-dibatalkan,
    .status-kedaluwarsa {
        background: #edf0f1;
        color: #687779;
    }

    .btn-teal {
        background: #087f79;
        color: white;
        border: 1px solid #087f79;
    }

    .btn-teal:hover {
        background: #066c67;
        color: white;
    }

    .action-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
    }

    .action-buttons .btn {
        font-size: 11px;
        padding: 5px 8px;
    }

    .countdown {
        font-weight: 700;
        color: #bd7b12;
        white-space: nowrap;
    }

    .countdown.expired {
        color: #c0443e;
    }

    .empty-state {
        padding: 45px 15px !important;
        text-align: center;
        color: #829294;
    }

    .pagination {
        margin-top: 18px;
    }
</style>

<div class="pesanan-page">

    <div class="d-flex justify-content-between align-items-start flex-wrap mb-3">
        <div>
            <h3 class="pesanan-heading">Pesanan Masuk</h3>
            <p class="pesanan-subtitle">
                Kelola permintaan pesanan ikan dari pembeli.
            </p>
        </div>
    </div>

    @php
        $labelStatus = [
            'Menunggu Konfirmasi' => 'Menunggu Konfirmasi',
            'Dikonfirmasi' => 'Dikonfirmasi',
            'Selesai' => 'Selesai',
            'Ditolak' => 'Ditolak',
            'Dibatalkan' => 'Dibatalkan',
            'Kedaluwarsa' => 'Kedaluwarsa',
            'Gagal' => 'Gagal',
        ];

        $classStatus = [
            'Menunggu Konfirmasi' => 'status-menunggu',
            'Dikonfirmasi' => 'status-dikonfirmasi',
            'Selesai' => 'status-selesai',
            'Ditolak' => 'status-ditolak',
            'Dibatalkan' => 'status-dibatalkan',
            'Kedaluwarsa' => 'status-kedaluwarsa',
            'Gagal' => 'status-gagal',
        ];
    @endphp

    <div class="status-tabs">
        <a href="{{ route('pengelola.pesanan.index') }}"
            class="{{ !$statusAktif ? 'active' : '' }}">
            Semua
        </a>

        @foreach ($statuses as $status)
            <a href="{{ route('pengelola.pesanan.index', ['status' => $status]) }}"
                class="{{ $statusAktif === $status ? 'active' : '' }}">
                {{ $labelStatus[$status] }}
                <span class="count">
                    {{ $jumlahStatus[$status] ?? 0 }}
                </span>
            </a>
        @endforeach
    </div>

    <div class="pesanan-table-card">
        <div class="table-responsive">
            <table class="table pesanan-table align-middle">
                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Pembeli</th>
                        <th>Ikan</th>
                        <th>Jumlah (kg)</th>
                        <th>Total</th>
                        <th>Sisa Waktu</th>
                        <th>Status</th>
                        <th style="min-width: 210px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pesanans as $p)
                        <tr>
                            <td>
                                <span class="order-number">
                                    #IM-{{ str_pad($p->id_pesanan, 6, '0', STR_PAD_LEFT) }}
                                </span>
                                <div class="muted-small">
                                    {{ $p->tanggal_pesanan?->format('d/m/Y H:i') ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <span class="buyer-name">
                                    {{ $p->pembeli?->nama ?? '-' }}
                                </span>
                                <div class="muted-small">
                                    {{ $p->pembeli?->no_whatsapp ?? '-' }}
                                </div>
                            </td>

                            <td>
                                {{ $p->ikan?->nama_ikan ?? '-' }}
                            </td>

                            <td>
                                {{ number_format((float) $p->jumlah_kg, 1, ',', '.') }} kg
                            </td>

                            <td class="fw-semibold">
                                Rp {{ number_format((float) $p->total_harga, 0, ',', '.') }}
                            </td>

                            <td>
                                @if ($p->status_pesanan === 'Menunggu Konfirmasi' && $p->batas_konfirmasi)
                                    <span class="countdown"
                                        data-deadline="{{ $p->batas_konfirmasi->timestamp }}">
                                        Menghitung...
                                    </span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

                            <td>
                                <span class="status-badge {{ $classStatus[$p->status_pesanan] ?? 'status-dibatalkan' }}">
                                    {{ $p->status_pesanan }}
                                </span>
                            </td>

                            <td>
                                <div class="action-buttons">

                                    @if ($p->status_pesanan === 'Menunggu Konfirmasi')
                                        <form method="POST"
                                            action="{{ route('pengelola.pesanan.update', $p) }}"
                                            onsubmit="return confirm('Konfirmasi pesanan ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                name="status_pesanan"
                                                value="Dikonfirmasi"
                                                class="btn btn-success">
                                                Konfirmasi
                                            </button>
                                        </form>

                                        <a href="{{ route('pengelola.pesanan.show', $p) }}"
                                            class="btn btn-outline-danger">
                                            Tolak
                                        </a>

                                    @elseif ($p->status_pesanan === 'Dikonfirmasi')
                                        <a href="{{ route('pengelola.pesanan.show', $p) }}"
                                            class="btn btn-success">
                                            Proses
                                        </a>
                                    @endif

                                    <a href="{{ route('pengelola.pesanan.show', $p) }}"
                                        class="btn btn-outline-secondary">
                                        Detail
                                    </a>

                                </div>

                                @if ($p->status_pesanan === 'Kedaluwarsa')
                                    <div class="muted-small mt-1">
                                        Batas waktu konfirmasi telah lewat.
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-state">
                                Belum ada pesanan pada kategori ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-end">
        {{ $pesanans->links() }}
    </div>

    <p class="muted-small mt-3">
        <i class="bi bi-info-circle"></i>
        Data pesanan diperbarui otomatis setiap 30 detik.
    </p>

</div>

<script>
    function updateCountdowns() {
        document.querySelectorAll('.countdown[data-deadline]').forEach(function (element) {
            const deadline = Number(element.dataset.deadline) * 1000;
            const remaining = Math.floor((deadline - Date.now()) / 1000);

            if (remaining <= 0) {
                element.textContent = '00:00:00';
                element.classList.add('expired');
                return;
            }

            const hours = Math.floor(remaining / 3600);
            const minutes = Math.floor((remaining % 3600) / 60);
            const seconds = remaining % 60;

            element.textContent =
                String(hours).padStart(2, '0') + ':' +
                String(minutes).padStart(2, '0') + ':' +
                String(seconds).padStart(2, '0');
        });
    }

    updateCountdowns();
    setInterval(updateCountdowns, 1000);

    setInterval(function () {
        window.location.reload();
    }, 30000);
</script>

@endsection
