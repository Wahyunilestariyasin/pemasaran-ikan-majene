
{{-- KARTU IKAN --}}
@if ($mode === 'guest')

    <div class="card fish-card h-100">

        @if ($ikan->foto)
            <img
                src="{{ asset('storage/' . $ikan->foto) }}"
                class="fish-card-img"
                alt="{{ $ikan->nama_ikan }}"
            >
        @else
            <div class="fish-card-placeholder d-flex align-items-center justify-content-center bg-light">
                <i class="bi bi-image text-secondary fs-2"></i>
            </div>
        @endif

        <div class="card-body d-flex flex-column">

            <h5 class="fish-card-title">
                {{ $ikan->nama_ikan }}
            </h5>

            <p class="fish-card-location">
                {{ $ikan->jenis_ikan }}
                · Titik {{ $ikan->pengelola->nama_titik_kumpul ?? 'Belum tersedia' }}
            </p>

            <div class="fish-card-price">
                Rp{{ number_format((float) $ikan->harga_per_kg, 0, ',', '.') }}/kg
            </div>

            <p class="fish-card-stock">
                Sisa stok {{ number_format((float) $ikan->stok, 2, ',', '.') }} kg
            </p>

            <div class="mt-auto">
                <a
                    href="{{ route('ikan.show', $ikan) }}"
                    class="fish-detail-btn"
                >
                    Lihat Detail
                </a>
            </div>

        </div>
    </div>

@else

    {{-- KARTU KHUSUS PEMBELI, FITUR LAMA DIPERTAHANKAN --}}
    <div class="card h-100 shadow-sm border-0">

        @if ($ikan->foto)
            <img
                src="{{ asset('storage/' . $ikan->foto) }}"
                class="card-img-top fish-card-img"
                alt="{{ $ikan->nama_ikan }}"
            >
        @else
            <div class="d-flex align-items-center justify-content-center bg-light fish-card-placeholder">
                <i class="bi bi-image text-secondary icon-3rem"></i>
            </div>
        @endif

        <div class="card-body d-flex flex-column">

            <h5 class="card-title fw-bold">
                {{ $ikan->nama_ikan }}
            </h5>

            <p class="text-muted mb-2">
                Jenis: {{ $ikan->jenis_ikan }}
            </p>

            <h5 class="fw-bold text-primary">
                Rp{{ number_format((float) $ikan->harga_per_kg, 0, ',', '.') }}
                <small class="text-muted fs-6">/ kg</small>
            </h5>

            <p class="mb-2">
                <i class="bi bi-box-seam"></i>
                Stok: {{ number_format((float) $ikan->stok, 2, ',', '.') }} kg
            </p>

            <hr>

            <p class="mb-1">
                <strong>Nelayan:</strong>
                {{ $ikan->nelayan->nama_nelayan ?? 'Belum tersedia' }}
            </p>

            <p class="mb-1">
                <strong>Titik kumpul:</strong>
                {{ $ikan->pengelola->nama_titik_kumpul ?? 'Belum tersedia' }}
            </p>

            <p class="text-muted small mb-0">
                <i class="bi bi-geo-alt"></i>
                {{ $ikan->pengelola->lokasi ?? 'Lokasi belum tersedia' }}
            </p>

            @if ($ikan->deskripsi)
                <p class="mt-3 mb-0">{{ $ikan->deskripsi }}</p>
            @endif

            <div class="mt-auto pt-3">
                @if ((float) $ikan->stok >= 0.5)

                    <form method="POST" action="{{ route('pembeli.pesanan.store') }}" class="input-group mb-2">
                        @csrf

                        <input type="hidden" name="id_ikan" value="{{ $ikan->id_ikan }}">

                        <input
                            type="number"
                            name="jumlah_kg"
                            class="form-control"
                            min="0.5"
                            max="{{ $ikan->stok }}"
                            step="0.5"
                            value="0.5"
                            required
                            aria-label="Jumlah kg"
                        >

                        <span class="input-group-text">kg</span>

                        <button class="btn btn-primary">
                            <i class="bi bi-cart-plus"></i> Pesan
                        </button>
                    </form>

                @else
                    <button class="btn btn-secondary w-100 mb-2" disabled>
                        Stok tidak mencukupi
                    </button>
                @endif

                <a
                    class="btn btn-outline-primary w-100"
                    href="{{ route('ikan.show', $ikan) }}"
                >
                    Lihat Detail
                </a>
            </div>

        </div>
    </div>

@endif
