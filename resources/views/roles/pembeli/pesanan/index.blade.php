@extends('roles.layout')
@section('title', $judul)
@section('body_class', 'page-pesanan-pembeli')

@section('content')
@php
    $kode = fn ($p) => '#PS-' . str_pad((string) $p->id_pesanan, 4, '0', STR_PAD_LEFT);
    $kg = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
    $rp = fn ($v) => 'Rp ' . number_format((float) $v, 0, ',', '.');
    $kelas = fn ($s) => 'st-' . \Illuminate\Support\Str::slug($s);
    $oto = $routeName === 'pembeli.pesanan.index';

    $terkonfirmasi = $pesanans->firstWhere('status_pesanan', 'Dikonfirmasi');
    $terpilih = $terkonfirmasi ?? $pesanans->first();

    $semuaStatus = ['Menunggu Konfirmasi', 'Dikonfirmasi', 'Selesai', 'Ditolak', 'Dibatalkan', 'Gagal', 'Kedaluwarsa'];
@endphp
<div class="po-wrap">

    <div class="po-head">
        <div>
            <h1>{{ $judul }}</h1>
            <p>{{ $keterangan }}@if ($oto) Halaman ini diperbarui otomatis setiap 30 detik.@endif</p>
        </div>

        <form method="GET" action="{{ route($routeName) }}" class="po-filter">
            @if ($oto)<span>Diperbarui otomatis</span>@endif
            <select name="status" onchange="this.form.submit()" aria-label="Filter status">
                <option value="">Semua status</option>
                @foreach ($statuses as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                @endforeach
            </select>
        </form>
    </div>

    @if ($terkonfirmasi)
        <div class="po-banner">
            Pesanan {{ $kode($terkonfirmasi) }} sudah dikonfirmasi. Nomor WhatsApp Pengelola kini terbuka.
        </div>
    @endif

    @if ($pesanans->isEmpty())
        <div class="po-kosong">
            <i class="bi bi-bag"></i>
            <p>Belum ada data pada halaman ini.</p>
            @if ($oto)<a href="{{ route('pembeli.katalog') }}">Cari ikan di katalog</a>@endif
        </div>
    @else
        <div class="po-grid">

            {{-- DAFTAR PESANAN --}}
            <div class="po-list">
                @foreach ($pesanans as $p)
                    <div class="po-item {{ $terpilih && $terpilih->is($p) ? 'aktif' : '' }}"
                         data-id="{{ $p->id_pesanan }}" role="button" tabindex="0">
                        <div class="po-item-top">
                            <strong>{{ $kode($p) }}</strong>
                            <span class="po-pill {{ $kelas($p->status_pesanan) }}">{{ $p->status_pesanan }}</span>
                        </div>
                        <div class="po-item-ikan">{{ $p->ikan->nama_ikan }} · {{ $kg($p->jumlah_kg) }} kg</div>
                        <div class="po-item-bawah">
                            <strong>{{ $rp($p->total_harga) }}</strong>
                            @if ($p->status_pesanan === 'Menunggu Konfirmasi' && $p->batas_konfirmasi)
                                <span class="po-sisa" data-batas="{{ $p->batas_konfirmasi->toIso8601String() }}">Sisa --:--:--</span>
                            @endif
                        </div>
                    </div>
                @endforeach

                @if ($pesanans->hasPages())
                    <div class="po-paging">{{ $pesanans->links() }}</div>
                @endif
            </div>

            {{-- DETAIL PESANAN --}}
            <div class="po-detail-box">
                @foreach ($pesanans as $p)
                    @php
                        $pengelola = $p->ikan->pengelola;
                        $wa = preg_replace('/\D/', '', $pengelola->no_whatsapp ?? '');
                        if (str_starts_with($wa, '0')) $wa = '62' . substr($wa, 1);
                        $titik = $pengelola->nama_titik_kumpul ?? null;
                        if ($titik && !\Illuminate\Support\Str::startsWith(mb_strtolower($titik), 'titik')) $titik = 'Titik Kumpul ' . $titik;
                        $alamatTitik = trim(($titik ?? 'Belum tersedia') . ($pengelola->lokasi ?? false ? ', ' . $pengelola->lokasi : ''));
                    @endphp
                    <section class="po-detail" data-id="{{ $p->id_pesanan }}" @if (!($terpilih && $terpilih->is($p))) hidden @endif>
                        <h2>Detail pesanan {{ $kode($p) }}</h2>
                        <span class="po-pill {{ $kelas($p->status_pesanan) }}">{{ $p->status_pesanan }}</span>

                        <dl>
                            <dt>Ikan</dt>
                            <dd>{{ $p->ikan->nama_ikan }} · {{ $kg($p->jumlah_kg) }} kg</dd>

                            <dt>Total</dt>
                            <dd>{{ $rp($p->total_harga) }}</dd>

                            <hr>

                            <dt>Ambil di titik kumpul</dt>
                            <dd>{{ $alamatTitik }}</dd>

                            @if ($p->status_pesanan === 'Dikonfirmasi')
                                <dt>Nomor WhatsApp Pengelola</dt>
                                <dd>
                                    @if ($wa)
                                        <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">{{ $pengelola->no_whatsapp }}</a>
                                    @else
                                        Belum tersedia
                                    @endif
                                </dd>
                            @endif
                        </dl>

                        <p class="po-catatan">
                            Pembatalan hanya bisa dilakukan saat Menunggu Konfirmasi.
                            Setelah dikonfirmasi, hubungi Pengelola lewat WhatsApp.
                        </p>

                        <div class="po-aksi">
                            <a href="{{ route('pembeli.pesanan.show', $p) }}">Riwayat status</a>
                            @if ($p->status_pesanan === 'Menunggu Konfirmasi')
                                <form method="POST" action="{{ route('pembeli.pesanan.cancel', $p) }}"
                                      onsubmit="return confirm('Batalkan pesanan ini?')">
                                    @csrf
                                    <button type="submit">Batalkan pesanan</button>
                                </form>
                            @endif
                        </div>
                    </section>
                @endforeach
            </div>
        </div>
    @endif

    <div class="po-legend">
        <span>Warna status:</span>
        @foreach ($semuaStatus as $st)
            <span class="po-pill {{ $kelas($st) }}">{{ $st }}</span>
        @endforeach
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const items = document.querySelectorAll('.po-item');
        const details = document.querySelectorAll('.po-detail');
        const KEY = 'po-terpilih';

        function pilih(id) {
            let ada = false;
            details.forEach(d => { const cocok = d.dataset.id === String(id); d.hidden = !cocok; ada = ada || cocok; });
            items.forEach(i => i.classList.toggle('aktif', i.dataset.id === String(id)));
            if (ada) { try { sessionStorage.setItem(KEY, id); } catch (e) {} }
            return ada;
        }

        items.forEach(i => {
            i.addEventListener('click', () => pilih(i.dataset.id));
            i.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); pilih(i.dataset.id); } });
        });

        // pulihkan pilihan setelah halaman dimuat ulang otomatis
        try { const s = sessionStorage.getItem(KEY); if (s) pilih(s); } catch (e) {}

        // hitung mundur batas konfirmasi
        const sisa = document.querySelectorAll('.po-sisa');
        const dua = n => String(n).padStart(2, '0');
        function tick() {
            sisa.forEach(el => {
                let d = Math.max(0, Math.floor((Date.parse(el.dataset.batas) - Date.now()) / 1000));
                el.textContent = 'Sisa ' + dua(Math.floor(d / 3600)) + ':' + dua(Math.floor(d % 3600 / 60)) + ':' + dua(d % 60);
            });
        }
        if (sisa.length) { tick(); setInterval(tick, 1000); }
    })();
</script>
@endpush