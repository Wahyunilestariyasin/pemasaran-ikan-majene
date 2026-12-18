
@extends('roles.layout')

@section('title', 'Keuangan')

@section('content')

<div class="container-fluid px-0">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Keuangan</h3>
        <p class="text-muted mb-0">
            Ringkasan pendapatan dari pesanan ikan yang telah selesai.
        </p>
    </div>

    {{-- Ringkasan Keuangan --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3">

                        <div class="rounded-3 p-3"
                             style="background:#e0f2ed;color:#08765f;">
                            <i class="bi bi-cash-stack fs-3"></i>
                        </div>

                        <div>
                            <div class="text-muted small mb-1">
                                Total Pendapatan
                            </div>

                            <h4 class="fw-bold mb-0">
                                Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                            </h4>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3">

                        <div class="rounded-3 p-3"
                             style="background:#e8eff8;color:#315b80;">
                            <i class="bi bi-receipt fs-3"></i>
                        </div>

                        <div>
                            <div class="text-muted small mb-1">
                                Transaksi Selesai
                            </div>

                            <h4 class="fw-bold mb-0">
                                {{ number_format($jumlahTransaksi, 0, ',', '.') }}
                            </h4>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Filter Tanggal --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <h6 class="fw-bold mb-3">
                <i class="bi bi-calendar3 me-2"></i>
                Filter Periode
            </h6>

            <form action="{{ route('pengelola.keuangan.index') }}"
                  method="GET">

                <div class="row g-3 align-items-end">

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">
                            Tanggal Mulai
                        </label>

                        <input type="date"
                               name="tanggal_mulai"
                               class="form-control"
                               value="{{ request('tanggal_mulai') }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">
                            Tanggal Akhir
                        </label>

                        <input type="date"
                               name="tanggal_akhir"
                               class="form-control"
                               value="{{ request('tanggal_akhir') }}">
                    </div>

                    <div class="col-md-4 d-flex gap-2">

                        <button type="submit" class="btn text-white"
                                style="background-color: #315b80; border-color: #315b80;">
                            <i class="bi bi-search me-1"></i>
                            Terapkan
                        </button>

                        <a href="{{ route('pengelola.keuangan.index') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>

                    </div>

                </div>
            </form>

        </div>
    </div>

    {{-- Riwayat Pendapatan --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-1">Riwayat Pendapatan</h5>
                    <p class="text-muted small mb-0">
                        Daftar pesanan yang telah selesai.
                    </p>
                </div>
            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Tanggal</th>
                            <th>ID Pesanan</th>
                            <th>Pembeli</th>
                            <th>Nama Ikan</th>
                            <th>Jumlah</th>
                            <th>Total Pendapatan</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($pesanans as $pesanan)

                            <tr>
                                <td>
                                    {{ $pesanans->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ $pesanan->tanggal_pesanan
                                        ? $pesanan->tanggal_pesanan->format('d/m/Y')
                                        : '-' }}
                                </td>

                                <td class="fw-semibold">
                                    #IM-{{ str_pad($pesanan->id_pesanan, 6, '0', STR_PAD_LEFT) }}
                                </td>

                                <td>
                                    {{ $pesanan->pembeli->nama ?? '-' }}
                                </td>

                                <td>
                                    {{ $pesanan->ikan->nama_ikan ?? '-' }}
                                </td>

                                <td>
                                    {{ number_format($pesanan->jumlah_kg, 2, ',', '.') }}
                                    kg
                                </td>

                                <td class="fw-semibold text-success">
                                    Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted"></i>

                                    <p class="text-muted mt-2 mb-0">
                                        Belum ada pendapatan dari pesanan yang selesai.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            @if ($pesanans->hasPages())
                <div class="mt-3">
                    {{ $pesanans->links() }}
                </div>
            @endif

        </div>
    </div>

</div>

@endsection
