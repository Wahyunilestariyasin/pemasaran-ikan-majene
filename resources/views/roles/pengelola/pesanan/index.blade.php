@extends('roles.layout') @section('title', 'Pesanan Masuk') @section('content')<h3>
    Pesanan Masuk</h3>
<div class="table-responsive">
    <table class="table bg-white align-middle">
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Pembeli</th>
                <th>Ikan</th>
                <th>Jumlah</th>
                <th>Total</th>
                <th>Batas Konfirmasi</th>
                <th>Status / Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pesanans as $p)
                <tr>
                    <td>{{ $p->tanggal_pesanan->format('d/m/Y H:i') }}</td>
                    <td>{{ $p->pembeli->nama }}<br><small>{{ $p->pembeli->no_whatsapp }}</small></td>
                    <td>{{ $p->ikan->nama_ikan }}</td>
                    <td>{{ $p->jumlah_kg }} kg</td>
                    <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                    <td>
                        @if ($p->status_pesanan === 'Menunggu Konfirmasi')
                            <span
                            class="{{ $p->batas_konfirmasi->diffInMinutes(now(), false) > -15 ? 'text-danger fw-bold' : 'text-muted' }}">{{ $p->batas_konfirmasi->format('d/m/Y H:i') }}</span>@else-
                        @endif
                    </td>
                    <td><span class="badge text-bg-info">{{ $p->status_pesanan }}</span>
                        <div class="mt-1"><a class="btn btn-sm btn-outline-primary"
                                href="{{ route('pengelola.pesanan.show', $p) }}">Detail</a>
                            @if ($p->status_pesanan === 'Menunggu Konfirmasi')
                                <form method="POST" action="{{ route('pengelola.pesanan.update', $p) }}"
                                    class="d-flex flex-wrap gap-1 mt-1">@csrf @method('PATCH')<button
                                        name="status_pesanan" value="Dikonfirmasi"
                                        class="btn btn-sm btn-success">Konfirmasi</button></form>
                                <form method="POST" action="{{ route('pengelola.pesanan.update', $p) }}"
                                    class="mt-1">@csrf @method('PATCH')<input type="hidden" name="status_pesanan"
                                        value="Ditolak"><input name="keterangan"
                                        class="form-control form-control-sm mb-1" placeholder="Alasan penolakan"
                                        required><button class="btn btn-sm btn-danger">Tolak</button></form>
                            @elseif($p->status_pesanan === 'Dikonfirmasi')
                                <a class="btn btn-sm btn-success mt-1" target="_blank" rel="noopener"
                                    href="https://wa.me/{{ preg_replace('/\D/', '', preg_replace('/^0/', '62', $p->pembeli->no_whatsapp ?? '')) }}">Hubungi
                                    via WhatsApp</a>
                                <form method="POST" action="{{ route('pengelola.pesanan.update', $p) }}"
                                    class="d-flex gap-1 mt-1"
                                    onsubmit="return confirm('Yakin mengonfirmasi hasil transaksi ini?')">@csrf
                                    @method('PATCH')<button name="status_pesanan" value="Selesai"
                                        class="btn btn-sm btn-success">Selesai</button><button name="status_pesanan"
                                        value="Gagal" class="btn btn-sm btn-danger">Gagal</button><input type="hidden"
                                        name="konfirmasi" value="1"></form>
                            @endif
                        </div>
                    </td>
            </tr>@empty<tr>
                    <td colspan="7">Belum ada pesanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>{{ $pesanans->links() }}@endsection
