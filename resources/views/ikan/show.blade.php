
@extends(auth()->check() ? 'roles.layout' : 'layouts.guest')

@section('title', $ikan->nama_ikan)

@section('content')

<style>
    .fish-detail-page {
        background: #faf7f2;
        min-height: 85vh;
        padding: 30px 0 45px;
    }

    .fish-detail-container {
        max-width: 1350px;
    }

    .detail-back {
        display: inline-block;
        color: #3b5b7a;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        margin-bottom: 22px;
    }

    .detail-back:hover {
        color: #1496a5;
    }

    .detail-image {
        width: 100%;
        height: 340px;
        object-fit: cover;
        border-radius: 8px;
    }

    .detail-image-placeholder {
        width: 100%;
        height: 340px;
        background: #e8eeee;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #78858a;
        border-radius: 8px;
    }

    .detail-category {
        color: #f16b50;
        font-size: 14px;
        font-weight: 800;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .detail-name {
        color: #203d49;
        font-size: 34px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .detail-stock {
        color: #78858a;
        font-size: 16px;
        margin-bottom: 22px;
    }

    .detail-price {
        color: #3b5b7a;
        font-size: 29px;
        font-weight: 800;
        margin-bottom: 16px;
    }

    .detail-description {
        color: #66777d;
        font-size: 16px;
        line-height: 1.7;
        margin-bottom: 28px;
    }

    .detail-info-card {
        height: 100%;
        background: #fff;
        border-radius: 10px;
        padding: 20px 22px;
    }

    .detail-info-label {
        color: #78858a;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .detail-info-title {
        color: #203d49;
        font-size: 18px;
        font-weight: 800;
        margin-bottom: 25px;
    }

    .detail-info-location {
        color: #78858a;
        font-size: 15px;
        line-height: 1.6;
        margin-bottom: 0;
    }

    .detail-contact-note {
        color: #78858a;
        font-size: 14px;
        margin-top: 20px;
        padding-left: 12px;
    }

    .order-panel {
        background: #fff;
        border-radius: 12px;
        padding: 26px 30px;
        margin-top: auto;
    }

    .order-title {
        color: #203d49;
        font-size: 19px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .quantity-control {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .quantity-control button {
        width: 60px;
        height: 62px;
        border: none;
        border-radius: 12px;
        background: #edf1f2;
        color: #3b5b7a;
        font-size: 27px;
        font-weight: 800;
    }

    .quantity-control button:hover {
        background: #dce8eb;
    }

    .quantity-control input {
        flex: 1;
        min-width: 0;
        height: 62px;
        border: none;
        outline: none;
        border-radius: 12px;
        background: #f3f5f6;
        text-align: center;
        color: #203d49;
        font-size: 22px;
        font-weight: 800;
    }

    .quantity-note {
        color: #78858a;
        font-size: 14px;
        margin-top: 5px;
        margin-bottom: 16px;
    }

    .order-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        border-top: 1px solid #e2e2df;
        padding-top: 15px;
        margin-bottom: 22px;
    }

    .order-total span:first-child {
        color: #203d49;
        font-size: 17px;
        font-weight: 800;
    }

    .order-total strong {
        color: #3b5b7a;
        font-size: 30px;
        font-weight: 800;
        text-align: right;
    }

    .order-button {
        display: block;
        width: 100%;
        padding: 15px;
        border: none;
        border-radius: 9px;
        background: #3b5b7a;
        color: #fff;
        text-decoration: none;
        text-align: center;
        font-size: 17px;
        font-weight: 800;
    }

    .order-button:hover {
        background: #29465f;
        color: white;
    }

    .order-register {
        display: block;
        text-align: center;
        color: #3b5b7a;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        margin-top: 12px;
    }

    .order-register:hover {
        color: #1496a5;
    }

    @media (max-width: 767px) {
        .fish-detail-page {
            padding: 25px 0 40px;
        }

        .detail-image,
        .detail-image-placeholder {
            height: 250px;
        }

        .detail-name {
            font-size: 30px;
        }

        .detail-price {
            font-size: 28px;
        }

        .order-panel {
            padding: 20px 17px;
        }

        .order-total strong {
            font-size: 23px;
        }

        .quantity-control button {
            width: 48px;
            height: 52px;
        }

        .quantity-control input {
            height: 52px;
            font-size: 18px;
        }
    }


/* PENYESUAIAN UKURAN DETAIL IKAN */
    .fish-detail-container {
        max-width: 1150px;
    }

    .fish-detail-page {
        padding: 25px 0 35px;
    }

    .detail-image,
    .detail-image-placeholder {
        height: 270px;
        border-radius: 8px;
    }

    .detail-name {
        font-size: 30px;
        margin-bottom: 8px;
    }

    .detail-category {
        font-size: 12px;
        margin-bottom: 7px;
    }

    .detail-stock {
        font-size: 14px;
        margin-bottom: 14px;
    }

    .detail-price {
        font-size: 25px;
        margin-bottom: 12px;
    }

    .detail-description {
        font-size: 14px;
        margin-bottom: 18px;
    }

    .detail-info-card {
        padding: 15px;
        border-radius: 8px;
    }

    .detail-info-label {
        font-size: 12px;
        margin-bottom: 7px;
    }

    .detail-info-title {
        font-size: 15px;
        margin-bottom: 12px;
    }

    .detail-info-location {
        font-size: 13px;
    }

    .detail-contact-note {
        font-size: 12px;
        margin-top: 12px;
    }

    .order-panel {
        padding: 18px 20px;
        border-radius: 9px;
    }

    .order-title {
        font-size: 16px;
        margin-bottom: 10px;
    }

    .quantity-control {
        gap: 7px;
    }

    .quantity-control button {
        width: 45px;
        height: 45px;
        font-size: 21px;
        border-radius: 8px;
    }

    .quantity-control input {
        height: 45px;
        font-size: 18px;
        border-radius: 8px;
    }

    .quantity-note {
        font-size: 12px;
        margin-bottom: 12px;
    }

    .order-total {
        padding-top: 10px;
        margin-bottom: 14px;
    }

    .order-total span:first-child {
        font-size: 14px;
    }

    .order-total strong {
        font-size: 23px;
    }

    .order-button {
        padding: 11px;
        font-size: 14px;
    }

    .order-register {
        font-size: 12px;
        margin-top: 9px;
    }

</style>

<section class="fish-detail-page">
    <div class="container fish-detail-container">

        {{-- TOMBOL KEMBALI --}}
        <a href="{{ $kembali }}" class="detail-back">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Katalog
        </a>

        <div class="row g-5">

            {{-- KOLOM KIRI --}}
            <div class="col-lg-6">

                {{-- FOTO IKAN --}}
                @if ($ikan->foto)
                    <img
                        src="{{ asset('storage/' . $ikan->foto) }}"
                        alt="{{ $ikan->nama_ikan }}"
                        class="detail-image"
                    >
                @else
                    <div class="detail-image-placeholder">
                        <div class="text-center">
                            <i class="bi bi-image fs-1"></i>
                            <p class="mb-0 mt-2">Foto belum tersedia</p>
                        </div>
                    </div>
                @endif

                {{-- INFORMASI TITIK KUMPUL DAN NELAYAN --}}
                <div class="row g-3 mt-4">

                    <div class="col-md-6">
                        <div class="detail-info-card">
                            <div class="detail-info-label">
                                Titik Kumpul
                            </div>

                            <h5 class="detail-info-title">
                                {{ $ikan->pengelola?->nama_titik_kumpul ?? 'Belum tersedia' }}
                            </h5>

                            <p class="detail-info-location">
                                {{ $ikan->pengelola?->lokasi ?? 'Lokasi belum tersedia' }}
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-info-card">
                            <div class="detail-info-label">
                                Nelayan Penyedia
                            </div>

                            <h5 class="detail-info-title">
                                {{ $ikan->nelayan?->nama_nelayan ?? 'Belum tersedia' }}
                            </h5>

                            <p class="detail-info-location">
                                {{ $ikan->nelayan?->alamat ?? 'Alamat belum tersedia' }}
                            </p>
                        </div>
                    </div>

                </div>

                <p class="detail-contact-note">
                    Kontak Pengelola tersedia setelah pesanan dikonfirmasi.
                </p>

            </div>

            {{-- KOLOM KANAN --}}
            <div class="col-lg-6 d-flex flex-column">

                {{-- INFORMASI IKAN --}}
                <div>
                    <div class="detail-category">
                        IKAN LAUT · {{ strtoupper($ikan->jenis_ikan) }}
                    </div>

                    <h1 class="detail-name">
                        {{ $ikan->nama_ikan }}
                    </h1>

                    <p class="detail-stock">
                        {{ $ikan->jenis_ikan }}
                        · Stok tersedia
                        {{ number_format((float) $ikan->stok, 2, ',', '.') }} kg
                    </p>

                    <div class="detail-price">
                        Rp {{ number_format((float) $ikan->harga_per_kg, 0, ',', '.') }} / kg
                    </div>

                    <p class="detail-description">
                        {{ $ikan->deskripsi ?: 'Informasi ikan belum tersedia.' }}
                    </p>
                </div>

                {{-- PANEL PEMESANAN --}}
                <div class="order-panel">

                    @if ((float) $ikan->stok < 0.5)

                        <div class="alert alert-warning mb-0">
                            Stok ikan habis atau tidak mencukupi untuk pesanan minimum.
                        </div>

                    @else

                        <div class="order-title">
                            Jumlah (kg)
                        </div>

                        @auth
                            @if (strtolower(auth()->user()->role) === 'pembeli')
                                <form
                                    method="POST"
                                    action="{{ route('pembeli.pesanan.store') }}"
                                >
                                    @csrf

                                    <input
                                        type="hidden"
                                        name="id_ikan"
                                        value="{{ $ikan->id_ikan }}"
                                    >

                                    <div class="quantity-control">
                                        <button type="button" id="kurang-jumlah">−</button>

                                        <input
                                            type="number"
                                            id="jumlah_kg"
                                            name="jumlah_kg"
                                            min="0.5"
                                            max="{{ $ikan->stok }}"
                                            step="0.5"
                                            value="{{ old('jumlah_kg', 2) }}"
                                            required
                                        >

                                        <button type="button" id="tambah-jumlah">+</button>
                                    </div>

                                    @error('jumlah_kg')
                                        <div class="text-danger small mt-2">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                    <p class="quantity-note">
                                        Minimal 0,5 kg, kelipatan 0,5 kg
                                    </p>

                                    <div class="order-total">
                                        <span>Perkiraan total</span>
                                        <strong id="perkiraan-total">Rp 0</strong>
                                    </div>

                                    <button type="submit" class="order-button">
                                        Buat Pesanan
                                    </button>
                                </form>

                            @else
                                <p class="text-muted">
                                    Login sebagai Pembeli untuk memesan ikan.
                                </p>
                            @endif

                        @else

                            {{-- PENGUNJUNG --}}
                            <div class="quantity-control">
                                <button type="button" id="kurang-jumlah">−</button>

                                <input
                                    type="number"
                                    id="jumlah_kg"
                                    min="0.5"
                                    max="{{ $ikan->stok }}"
                                    step="0.5"
                                    value="2"
                                >

                                <button type="button" id="tambah-jumlah">+</button>
                            </div>

                            <p class="quantity-note">
                                Minimal 0,5 kg, kelipatan 0,5 kg
                            </p>

                            <div class="order-total">
                                <span>Perkiraan total</span>
                                <strong id="perkiraan-total">Rp 0</strong>
                            </div>

                            <a href="{{ route('login') }}" class="order-button">
                                Masuk untuk Memesan
                            </a>

                            <a href="{{ route('register') }}" class="order-register">
                                Belum punya akun? Daftar sebagai Pembeli
                            </a>

                        @endauth

                    @endif

                </div>
            </div>

        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    const jumlah = document.getElementById('jumlah_kg');

    if (jumlah) {
        const harga = {{ (float) $ikan->harga_per_kg }};
        const stok = {{ (float) $ikan->stok }};
        const total = document.getElementById('perkiraan-total');

        const formatRupiah = angka =>
            'Rp ' + new Intl.NumberFormat('id-ID').format(angka);

        function hitungTotal() {
            let nilai = parseFloat(jumlah.value) || 0;
            total.textContent = formatRupiah(nilai * harga);
        }

        document.getElementById('kurang-jumlah')?.addEventListener('click', function () {
            let nilai = parseFloat(jumlah.value) || 0.5;
            jumlah.value = Math.max(0.5, nilai - 0.5).toFixed(1);
            hitungTotal();
        });

        document.getElementById('tambah-jumlah')?.addEventListener('click', function () {
            let nilai = parseFloat(jumlah.value) || 0.5;

            if (nilai + 0.5 <= stok) {
                jumlah.value = (nilai + 0.5).toFixed(1);
                hitungTotal();
            }
        });

        jumlah.addEventListener('input', hitungTotal);
        hitungTotal();
    }
</script>
@endpush
