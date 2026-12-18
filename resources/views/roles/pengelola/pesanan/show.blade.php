
@extends('roles.layout')

@section('title', 'Detail Pesanan')

@section('content')

<style>
    .detail-page {
        color: #293e42;
    }

    .detail-back {
        text-decoration: none;
        color: #087f79;
        font-size: 14px;
        font-weight: 600;
    }

    .detail-title {
        font-weight: 700;
        margin-bottom: 5px;
    }

    .detail-subtitle {
        font-size: 13px;
        color: #829193;
    }

    .detail-card {
        background: white;
        border: 1px solid #e5ecea;
        border-radius: 13px;
        padding: 22px;
        height: 100%;
    }

    .detail-card h6 {
        font-weight: 700;
        margin-bottom: 18px;
    }

    .detail-label {
        font-size: 12px;
        color: #859496;
        margin-bottom: 4px;
    }

    .detail-value {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 15px;
        overflow-wrap: anywhere;
    }

    .detail-order-name {
        font-size: 18px;
        font-weight: 700;
    }

    .detail-price {
        font-size: 17px;
        font-weight: 700;
        color: #087f79;
    }

    .detail-total {
        background: #f4f8f7;
        padding: 14px;
        border-radius: 9px;
    }

    .detail-total strong {
        font-size: 17px;
        color: #087f79;
    }

    .history-item {
        position: relative;
        padding: 0 0 22px 25px;
        border-left: 2px solid #dce8e5;
        margin-left: 7px;
    }

    .history-item:last-child {
        border-left-color: transparent;
        padding-bottom: 0;
    }

    .history-dot {
        position: absolute;
        left: -7px;
        top: 3px;
        width: 12px;
        height: 12px;
        background: #087f79;
        border-radius: 50%;
    }

    .history-status {
        font-size: 13px;
        font-weight: 700;
    }

    .history-info {
        font-size: 12px;
        color: #859496;
        margin-top: 4px;
    }

    .deadline-box {
        background: #fff7e5;
        border: 1px solid #f4e2b5;
        border-radius: 10px;
        padding: 16px;
    }

    .deadline-time {
        font-size: 23px;
        font-weight: 700;
        color: #a66b00;
    }

    .btn-teal {
        background: #087f79;
        color: white;
        border-color: #087f79;
    }

    .btn-teal:hover {
        background: #066c67;
        color: white;
    }

    .action-card {
        background: #f7faf9;
        border: 1px solid #e5ecea;
        border-radius: 12px;
        padding: 18px;
    }
</style>

@php
    $menunggu = $pesanan->status_pesanan === 'Menunggu Konfirmasi';
    $dikonfirmasi = $pesanan->status_pesanan === 'Dikonfirmasi';

    $statusClass = match ($pesanan->status_pesanan) {
        'Menunggu Konfirmasi' => 'bg-warning-subtle text-warning-emphasis',
        'Dikonfirmasi', 'Selesai' => 'bg-success-subtle text-success-emphasis',
        'Ditolak', 'Gagal' => 'bg-danger-subtle text-danger-emphasis',
        default => 'bg-secondary-subtle text-secondary-emphasis',
    };
@endphp

<div class="detail-page">

    <a href="{{ route('pengelola.pesanan.index') }}" class="detail-back">
        ← Pesanan masuk
    </a>

    <div class="d-flex justify-content-between align-items-start flex-wrap mt-3 mb-4 gap-2">
        <div>
            <h3 class="detail-title">
                Pesanan #IM-{{ str_pad($pesanan->id_pesanan, 6, '0', STR_PAD_LEFT) }}
            </h3>

            <div class="detail-subtitle">
                Dibuat {{ $pesanan->tanggal_pesanan?->format('d M Y, H:i') ?? '-' }}
            </div>
        </div>

        <span class="badge rounded-pill px-3 py-2 {{ $statusClass }}">
            {{ $pesanan->status_pesanan }}
        </span>
    </div>

    @if ($menunggu || $dikonfirmasi)
        <div class="action-card mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h6 class="fw-bold mb-1">Tindakan untuk pesanan ini</h6>
                    <small class="text-muted">
                        @if ($menunggu)
                            Periksa ketersediaan ikan sebelum mengonfirmasi.
                        @else
                            Perbarui status setelah proses transaksi selesai.
                        @endif
                    </small>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    @if ($menunggu)
                        <button type="button"
                            class="btn btn-outline-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#modalTolak">
                            Tolak Pesanan
                        </button>

                        <form method="POST"
                            action="{{ route('pengelola.pesanan.update', $pesanan) }}"
                            onsubmit="return confirm('Apakah kamu yakin ingin mengonfirmasi pesanan ini?')">
                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                name="status_pesanan"
                                value="Dikonfirmasi"
                                class="btn btn-teal">
                                Konfirmasi Pesanan
                            </button>
                        </form>
                    @elseif ($dikonfirmasi)
                        <a class="btn btn-success"
                            target="_blank"
                            rel="noopener"
                            href="https://wa.me/{{ preg_replace('/\D/', '', preg_replace('/^0/', '62', $pesanan->pembeli?->no_whatsapp ?? '')) }}">
                            Hubungi Pembeli via WhatsApp
                        </a>

                        <form method="POST"
                            action="{{ route('pengelola.pesanan.update', $pesanan) }}"
                            onsubmit="return confirm('Yakin menandai pesanan ini sebagai Selesai?')">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="konfirmasi" value="1">
                            <button type="submit"
                                name="status_pesanan"
                                value="Selesai"
                                class="btn btn-success">
                                Tandai Selesai
                            </button>
                        </form>

                        <form method="POST"
                            action="{{ route('pengelola.pesanan.update', $pesanan) }}"
                            onsubmit="return confirm('Yakin menandai transaksi ini sebagai Gagal? Stok akan dikembalikan.')">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="konfirmasi" value="1">
                            <button type="submit"
                                name="status_pesanan"
                                value="Gagal"
                                class="btn btn-outline-danger">
                                Tandai Gagal
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <div class="row g-3 mb-4">

        <div class="col-lg-5">
            <div class="detail-card">
                <h6>Informasi Pembeli</h6>

                <div class="detail-label">Nama</div>
                <div class="detail-value">
                    {{ $pesanan->pembeli?->nama ?? '-' }}
                </div>

                <div class="detail-label">Email</div>
                <div class="detail-value">
                    {{ $pesanan->pembeli?->email ?? '-' }}
                </div>

                <div class="detail-label">Telepon</div>
                <div class="detail-value mb-0">
                    {{ $pesanan->pembeli?->no_whatsapp ?? '-' }}
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="detail-card">
                <h6>Informasi Pesanan</h6>

                <div class="detail-order-name">
                    {{ $pesanan->ikan?->nama_ikan ?? '-' }}
                </div>

                <div class="detail-subtitle mb-3">
                    Nelayan:
                    {{ $pesanan->ikan?->nelayan?->nama_nelayan ?? '-' }}
                </div>

                <div class="detail-price mb-4">
                    Rp {{ number_format((float) $pesanan->harga_satuan, 0, ',', '.') }} / kg
                </div>

                <div class="row g-3 detail-total">
                    <div class="col-4">
                        <div class="detail-label">Jumlah</div>
                        <strong>
                            {{ number_format((float) $pesanan->jumlah_kg, 1, ',', '.') }} kg
                        </strong>
                    </div>

                    <div class="col-4">
                        <div class="detail-label">Total</div>
                        <strong>
                            Rp {{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="col-4">
                        <div class="detail-label">Stok saat ini</div>
                        <strong>
                            {{ number_format((float) ($pesanan->ikan?->stok ?? 0), 1, ',', '.') }} kg
                        </strong>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="row g-3">

        <div class="col-lg-7">
            <div class="detail-card">
                <h6>Riwayat Status</h6>

                @forelse ($pesanan->riwayat as $r)
                    <div class="history-item">
                        <span class="history-dot"></span>

                        <div class="history-status">
                            {{ $r->status_baru }}
                        </div>

                        <div class="history-info">
                            {{ $r->tanggal_perubahan?->format('d M, H:i') ?? '-' }}
                            ·
                            {{ $r->pengguna?->nama ?? 'Sistem' }}
                        </div>

                        @if ($r->keterangan)
                            <div class="history-info">
                                {{ $r->keterangan }}
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-muted mb-0">
                        Belum ada riwayat status.
                    </p>
                @endforelse
            </div>
        </div>

        <div class="col-lg-5">
            <div class="detail-card">

                <h6>Batas Konfirmasi</h6>

                @if ($menunggu && $pesanan->batas_konfirmasi)
                    <div class="deadline-box mb-3">
                        <div class="detail-label">
                            Sisa waktu konfirmasi
                        </div>

                        <div class="deadline-time countdown"
                            data-deadline="{{ $pesanan->batas_konfirmasi->timestamp }}">
                            Menghitung...
                        </div>
                    </div>

                    <p class="text-muted small mb-0">
                        Pesanan kedaluwarsa otomatis jika tidak dikonfirmasi dalam 1 jam.
                    </p>
                @else
                    <p class="text-muted mb-0">
                        Batas konfirmasi:
                        {{ $pesanan->batas_konfirmasi?->format('d/m/Y H:i') ?? '-' }}
                    </p>
                @endif

                @if ($dikonfirmasi)
                    <hr>

                    <p class="text-muted small mb-0">
                        Pastikan proses transaksi telah selesai sebelum memperbarui status.
                    </p>
                @elseif ($menunggu)
                    <hr>

                    <p class="text-muted small mb-0">
                        Pastikan ikan tersedia. Kontak WhatsApp Pengelola akan terlihat oleh Pembeli setelah pesanan dikonfirmasi.
                    </p>
                @endif

            </div>
        </div>

    </div>

    <div class="mt-4">
        <a href="{{ route('pengelola.pesanan.index') }}"
            class="btn btn-outline-secondary">
            Kembali ke Pesanan Masuk
        </a>
    </div>

</div>

@if ($menunggu)
    <div class="modal fade" id="modalTolak" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4">

                <form method="POST"
                    action="{{ route('pengelola.pesanan.update', $pesanan) }}">
                    @csrf
                    @method('PATCH')

                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold">
                            Tolak pesanan ini?
                        </h5>

                        <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <input type="hidden"
                            name="status_pesanan"
                            value="Ditolak">

                        <label class="form-label fw-semibold">
                            Alasan penolakan (wajib diisi)
                        </label>

                        <textarea name="keterangan"
                            class="form-control @error('keterangan') is-invalid @enderror"
                            rows="4"
                            placeholder="Tulis alasan penolakan..."
                            required>{{ old('keterangan') }}</textarea>

                        @error('keterangan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="small text-muted mt-3">
                            Stok ikan akan dikembalikan otomatis setelah pesanan ditolak.
                        </div>
                    </div>

                    <div class="modal-footer border-0">
                        <button type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal">
                            Batal
                        </button>

                        <button type="submit" class="btn btn-danger">
                            Tolak Pesanan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endif

<script>
    function updateDetailCountdown() {
        document.querySelectorAll('.countdown[data-deadline]').forEach(function (element) {
            const deadline = Number(element.dataset.deadline) * 1000;
            const remaining = Math.floor((deadline - Date.now()) / 1000);

            if (remaining <= 0) {
                element.textContent = '00:00:00';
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

    updateDetailCountdown();
    setInterval(updateDetailCountdown, 1000);

    @if ($errors->has('keterangan'))
        document.addEventListener('DOMContentLoaded', function () {
            const modalElement = document.getElementById('modalTolak');

            if (modalElement) {
                bootstrap.Modal.getOrCreateInstance(modalElement).show();
            }
        });
    @endif
</script>

@endsection
