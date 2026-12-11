@extends('roles.layout') @section('title', 'Dashboard Pengelola') @section('content')<h3>
    Dashboard Pengelola</h3>
<div class="row g-3 my-2">
    <div class="col-md-4">
        <div class="card card-body"><small>Pesanan Menunggu</small>
            <h3>{{ $pesananMasuk }}</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-body"><small>Total Penjualan (Selesai)</small>
            <h3>Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-body"><small>Sisa Stok (kg)</small>
            <h3>{{ number_format($sisaStok, 2, ',', '.') }}</h3>
        </div>
    </div>
</div>
<h5 class="mt-4">Pesanan Terbaru</h5>
<div class="table-responsive">
    <table class="table table-striped bg-white">
        <thead>
            <tr>
                <th>Pembeli</th>
                <th>Ikan</th>
                <th>Jumlah</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pesanans as $p)
                <tr>
                    <td>{{ $p->pembeli->nama }}</td>
                    <td>{{ $p->ikan->nama_ikan }}</td>
                    <td>{{ $p->jumlah_kg }} kg</td>
                    <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                    <td>{{ $p->status_pesanan }}</td>
            </tr>@empty<tr>
                    <td colspan="5">Belum ada pesanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>{{ $pesanans->links() }}@endsection
