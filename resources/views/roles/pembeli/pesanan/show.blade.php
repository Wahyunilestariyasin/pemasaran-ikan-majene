@extends('roles.layout')
@section('title', $ikan->nama_ikan)
@section('body_class', 'page-ikan-pembeli')

@section('content')
@php
    $stok = (float) $ikan->stok;
    $habis = $stok < 0.5;
    $kg = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
    $kata = \Illuminate\Support\Str::of($ikan->nama_ikan)->replaceMatches('/^ikan\s+/i', '')->before(' ')->upper();
    $awal = $habis ? 0 : (float) old('jumlah_kg', min(2, floor($stok * 2) / 2));
@endphp

<div class="ip-wrap">
    <div class="ip-grid">

        {{-- KOLOM KIRI --}}
        <div class="ip-kiri">
            @if ($ikan->foto)
                <img class="ip-foto" src="{{ asset('storage/' . $ikan->foto) }}" alt="{{ $ikan->nama_ikan }}">
            @else
                <div class="ip-foto ip-foto-kosong"><i class="bi bi-image"></i><span>Foto belum tersedia</span></div>
            @endif

            <div class="ip-info">
                <div class="ip-info-card">
                    <small>Titik Kumpul</small>
                    <strong>{{ $ikan->pengelola?->nama_titik_kumpul ?? 'Belum tersedia' }}</strong>
                    <p>{{ $ikan->pengelola?->lokasi ?? 'Lokasi belum tersedia' }}</p>
                </div>
                <div class="ip-info-card">
                    <small>Nelayan Penyedia</small>
                    <strong>{{ $ikan->nelayan?->nama_nelayan ?? 'Belum tersedia' }}</strong>
                    <p>{{ $ikan->nelayan?->alamat ?? 'Alamat belum tersedia' }}</p>
                </div>
            </div>

            <p class="ip-kontak">Kontak Pengelola tersedia setelah pesanan dikonfirmasi.</p>
        </div>

        {{-- KOLOM KANAN --}}
        <div class="ip-kanan">
            <div>
                @if ($habis)
                    <div class="ip-habis">Ikan ini sudah tidak tersedia</div>
                @endif

                <div class="ip-kategori">{{ strtoupper($ikan->jenis_ikan) }} · {{ $kata }}</div>
                <h1 class="ip-nama">{{ $ikan->nama_ikan }}</h1>
                <p class="ip-stok">{{ $ikan->jenis_ikan }} · {{ $habis ? 'Stok habis' : 'Stok tersedia ' . $kg($stok) . ' kg' }}</p>
                <div class="ip-harga {{ $habis ? 'mati' : '' }}">Rp {{ number_format((float) $ikan->harga_per_kg, 0, ',', '.') }} / kg</div>
                <p class="ip-deskripsi">{{ $ikan->deskripsi ?: 'Informasi ikan belum tersedia.' }}</p>
            </div>

            <form method="POST" action="{{ route('pembeli.pesanan.store') }}" class="ip-panel">
                @csrf
                <input type="hidden" name="id_ikan" value="{{ $ikan->id_ikan }}">
                <input type="hidden" name="jumlah_kg" id="jumlah_kg" value="{{ $awal }}">

                <div class="ip-label">Jumlah (kg)</div>
                <div class="ip-qty">
                    <button type="button" id="kurang-jumlah" aria-label="Kurangi" @disabled($habis)>−</button>
                    <div class="ip-qty-nilai" id="tampil-jumlah">{{ $habis ? '0' : '' }}</div>
                    <button type="button" id="tambah-jumlah" aria-label="Tambah" @disabled($habis)>+</button>
                </div>
                <p class="ip-qty-note">Minimal 0,5 kg, kelipatan 0,5 kg</p>

                <div class="ip-total">
                    <span>Perkiraan total</span>
                    <strong id="perkiraan-total">{{ $habis ? '—' : 'Rp 0' }}</strong>
                </div>

                <button type="submit" class="ip-pesan" @disabled($habis)>Pesan Sekarang</button>
                <p class="ip-pesan-note">
                    {{ $habis ? 'Ikan ini sudah tidak tersedia. Coba ikan lain dari katalog.' : 'Pesanan menunggu konfirmasi Pengelola dalam 1 jam.' }}
                </p>
            </form>
        </div>
    </div>
</div>
@endsection

@unless ($habis)
@push('scripts')
<script>
    (function () {
        const harga = {{ (float) $ikan->harga_per_kg }};
        const stok = {{ $stok }};
        const input = document.getElementById('jumlah_kg');
        const tampil = document.getElementById('tampil-jumlah');
        const total = document.getElementById('perkiraan-total');
        let nilai = parseFloat(input.value) || 0.5;

        function render() {
            input.value = String(nilai);
            tampil.textContent = new Intl.NumberFormat('id-ID').format(nilai) + ' kg';
            total.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(nilai * harga);
        }

        document.getElementById('kurang-jumlah').addEventListener('click', () => {
            nilai = Math.max(0.5, nilai - 0.5); render();
        });
        document.getElementById('tambah-jumlah').addEventListener('click', () => {
            if (nilai + 0.5 <= stok) { nilai += 0.5; render(); }
        });
        render();
    })();
</script>
@endpush
@endunless