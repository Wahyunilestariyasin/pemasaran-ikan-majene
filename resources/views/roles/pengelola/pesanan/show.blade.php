@extends('roles.layout') @section('title', 'Detail Pesanan') @section('content')<h3>
    Detail Pesanan #{{ $pesanan->id_pesanan }}</h3>
<div class="card mb-3">
    <div class="card-body">
        <p><b>Pembeli:</b> {{ $pesanan->pembeli->nama }} ({{ $pesanan->pembeli->no_whatsapp }})</p>
        <p><b>Ikan:</b> {{ $pesanan->ikan->nama_ikan }}</p>
        <p><b>Jumlah:</b> {{ $pesanan->jumlah_kg }} kg</p>
        <p><b>Total:</b> Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</p>
        <p><b>Status:</b> {{ $pesanan->status_pesanan }}</p>
        <p><b>Batas konfirmasi:</b> {{ $pesanan->batas_konfirmasi->format('d/m/Y H:i') }}</p>
        @if ($pesanan->status_pesanan === 'Dikonfirmasi')
            <a class="btn btn-success" target="_blank" rel="noopener"
                href="https://wa.me/{{ preg_replace('/\D/', '', preg_replace('/^0/', '62', $pesanan->pembeli->no_whatsapp ?? '')) }}">Hubungi
                Pembeli via WhatsApp</a>
        @endif
    </div>
</div>
<h5>Riwayat Status</h5>
<ul class="list-group mb-3">
    @forelse($pesanan->riwayat as $r)
        <li class="list-group-item"><b>{{ $r->status_baru }}</b> —
            {{ $r->tanggal_perubahan->format('d/m/Y H:i') }}<br><small>{{ $r->pengguna?->nama ?? 'Sistem' }} ·
            {{ $r->keterangan }}</small></li>@empty<li class="list-group-item">Belum ada riwayat.</li>
    @endforelse
</ul><a class="btn btn-secondary" href="{{ route('pengelola.pesanan.index') }}">Kembali</a>@endsection
