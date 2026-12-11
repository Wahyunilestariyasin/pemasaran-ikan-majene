@extends('roles.layout') @section('title', $judul) @section('content')<h3 class="mb-0">
    {{ $judul }}</h3>
<p class="text-muted">{{ $keterangan }}</p>
<form method="GET" action="{{ route($routeName) }}" class="mb-3">
    <div class="input-group"><select name="status" class="form-select">
            <option value="">Semua status</option>
            @foreach ($statuses as $st)
                <option @selected(request('status') === $st)>{{ $st }}</option>
            @endforeach
        </select>
        <button class="btn btn-primary">Filter</button>
    </div>
</form>
<div class="table-responsive">
    <table class="table bg-white">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Ikan</th>
                <th>Jumlah</th>
                <th>Total</th>
                <th>Status</th>
                <th>Detail</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pesanans as $p)
                <tr>
                    <td>{{ $p->tanggal_pesanan->format('d/m/Y H:i') }}</td>
                    <td>{{ $p->ikan->nama_ikan }}</td>
                    <td>{{ $p->jumlah_kg }} kg</td>
                    <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                    <td><span
                            class="badge text-bg-{{ in_array($p->status_pesanan, ['Selesai', 'Dikonfirmasi']) ? 'success' : (in_array($p->status_pesanan, ['Menunggu Konfirmasi']) ? 'warning' : 'danger') }}">{{ $p->status_pesanan }}</span>
                    </td>
                    <td class="d-flex gap-1"><a class="btn btn-sm btn-primary"
                            href="{{ route('pembeli.pesanan.show', $p) }}">Detail</a>
                        @if ($p->status_pesanan === 'Menunggu Konfirmasi')
                            <form method="POST" action="{{ route('pembeli.pesanan.cancel', $p) }}"
                                onsubmit="return confirm('Batalkan pesanan ini?')">@csrf<button
                                    class="btn btn-sm btn-outline-danger">Batal</button></form>
                        @endif
                    </td>
            </tr>@empty<tr>
                    <td colspan="6">Belum ada data pada halaman ini.@if ($routeName === 'pembeli.pesanan.index')
                            <a href="{{ route('pembeli.katalog') }}">Cari ikan di katalog</a>
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>{{ $pesanans->links() }}@endsection
