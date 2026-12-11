@extends('roles.layout') @section('title', 'Detail Pesanan') @section('content')<h3>
    Detail Pesanan #{{ $pesanan->id_pesanan }}</h3>
<div class="card card-body mb-3">
    <p><b>Ikan:</b> {{ $pesanan->ikan->nama_ikan }}</p>
    <p><b>Jumlah:</b> {{ $pesanan->jumlah_kg }} kg</p>
    <p><b>Harga satuan:</b> Rp {{ number_format($pesanan->harga_satuan, 0, ',', '.') }}</p>
    <p><b>Total:</b> Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</p>
    <p><b>Status:</b> <span id="status-pesanan">{{ $pesanan->status_pesanan }}</span></p>
    @if ($pesanan->status_pesanan === 'Menunggu Konfirmasi')
        <p>Batas konfirmasi: {{ $pesanan->batas_konfirmasi->format('d/m/Y H:i:s') }}</p>
        <form method="POST" action="{{ route('pembeli.pesanan.cancel', $pesanan) }}"
            onsubmit="return confirm('Batalkan pesanan ini?')">@csrf<button class="btn btn-outline-danger">Batalkan
                Pesanan</button></form>
        @endif @if ($kontakTersedia)@php($wa = preg_replace('/\D/', '', $pesanan->ikan->pengelola->no_whatsapp ?? ''))
            @if (str_starts_with($wa, '0'))
                @php($wa = '62' . substr($wa, 1))
            @endif
            <hr>
            <h5>Kontak Pengelola</h5>
            <p>{{ $pesanan->ikan->pengelola->nama }} — {{ $pesanan->ikan->pengelola->nama_titik_kumpul }}</p>
            <p>{{ $pesanan->ikan->pengelola->lokasi }}</p><a class="btn btn-success" target="_blank" rel="noopener"
            href="https://wa.me/{{ $wa }}">WhatsApp Pengelola</a>@else<p class="text-muted">Kontak
                Pengelola hanya tersedia setelah pesanan dikonfirmasi.</p>
        @endif
</div>
<h5>Riwayat Status</h5>
<ul>
    @foreach ($pesanan->riwayat as $r)
        <li>{{ $r->tanggal_perubahan->format('d/m/Y H:i') }} — {{ $r->status_lama ?? 'Dibuat' }} →
            {{ $r->status_baru }} {{ $r->keterangan ? '(' . $r->keterangan . ')' : '' }}</li>
    @endforeach
</ul>@endsection @push('scripts')
<script>
    setInterval(async () => {
        try {
            const r = await fetch('{{ route('pembeli.pesanan.status', $pesanan) }}');
            const d = await r.json();
            document.getElementById('status-pesanan').textContent = d.status;
            if (d.status !== 'Menunggu Konfirmasi') location.reload();
        } catch (e) {}
    }, 30000);
</script>
@endpush
