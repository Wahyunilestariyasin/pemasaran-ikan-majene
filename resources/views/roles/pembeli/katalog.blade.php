@extends('roles.layout')
@section('title', 'Katalog Ikan')
@section('body_class', 'page-katalog-pembeli')

@section('content')
<div class="kp-wrap">

    <div class="kp-head">
        <h1>Katalog Ikan</h1>
        <span class="kp-auto">Diperbarui otomatis</span>
    </div>

    <form action="{{ route('pembeli.katalog') }}" method="GET" class="kp-search">
        <div class="kp-search-row">
            <input type="text" name="cari" value="{{ request('cari') }}"
                   placeholder="Cari berdasarkan nama atau jenis ikan" aria-label="Cari ikan">
            <button type="submit">Cari</button>
        </div>

        {{-- Filter lanjutan tetap tersedia, tapi disembunyikan agar tampilan bersih --}}
        <details class="kp-filter" @if (request()->hasAny(['jenis', 'harga_min', 'harga_max', 'urut', 'titik_kumpul'])) open @endif>
            <summary>Filter lanjutan</summary>
            <div class="kp-filter-grid">
                <select name="jenis" aria-label="Jenis ikan">
                    <option value="">Semua jenis</option>
                    @foreach ($jenisIkan ?? [] as $jenis)
                        <option value="{{ $jenis }}" @selected(request('jenis') === $jenis)>{{ $jenis }}</option>
                    @endforeach
                </select>
                <input type="number" name="harga_min" min="0" placeholder="Harga min." value="{{ request('harga_min') }}">
                <input type="number" name="harga_max" min="0" placeholder="Harga maks." value="{{ request('harga_max') }}">
                <select name="urut" aria-label="Urutkan">
                    <option value="">Terbaru</option>
                    <option value="termurah" @selected(request('urut') === 'termurah')>Termurah</option>
                    <option value="termahal" @selected(request('urut') === 'termahal')>Termahal</option>
                </select>
                <input type="text" name="titik_kumpul" placeholder="Nama titik kumpul" value="{{ request('titik_kumpul') }}">
            </div>
        </details>
    </form>

    <div class="kp-grid">
        @forelse ($ikans as $ikan)
            <article class="kp-card">
                @if ($ikan->foto)
                    <img class="kp-img" src="{{ asset('storage/' . $ikan->foto) }}" alt="{{ $ikan->nama_ikan }}">
                @else
                    <div class="kp-img kp-img-kosong"><i class="bi bi-image"></i></div>
                @endif

                <div class="kp-body">
                    <h2>{{ $ikan->nama_ikan }}</h2>
                    <p class="kp-meta">{{ $ikan->jenis_ikan }} · Titik {{ $ikan->pengelola->nama_titik_kumpul ?? 'Belum tersedia' }}</p>
                    <div class="kp-harga">Rp {{ number_format((float) $ikan->harga_per_kg, 0, ',', '.') }}/kg</div>
                    <p class="kp-stok">Sisa stok {{ rtrim(rtrim(number_format((float) $ikan->stok, 2, ',', '.'), '0'), ',') }} kg</p>
                    <a href="{{ route('ikan.show', $ikan) }}" class="kp-detail">Lihat Detail</a>
                </div>
            </article>
        @empty
            <div class="kp-kosong">
                <i class="bi bi-water"></i>
                <h5>Ikan tidak ditemukan</h5>
                <p>Coba ubah kata kunci atau filter pencarian.</p>
            </div>
        @endforelse
    </div>

    <div class="kp-paging">{{ $ikans->links() }}</div>
</div>
@endsection

@push('scripts')
    @include('partials.refresh-katalog')
@endpush