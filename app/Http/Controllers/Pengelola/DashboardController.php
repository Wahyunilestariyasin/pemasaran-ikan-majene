<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Ikan;
use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $ids = Ikan::where('id_pengelola', Auth::id())->pluck('id_ikan');
        $pesanan = Pesanan::whereIn('id_ikan', $ids);
        $pesananMasuk = (clone $pesanan)->where('status_pesanan', 'Menunggu Konfirmasi')->count();
        $totalPenjualan = (clone $pesanan)->where('status_pesanan', 'Selesai')->sum('total_harga');
        $sisaStok = Ikan::where('id_pengelola', Auth::id())->sum('stok');
        $pesanans = (clone $pesanan)->with(['pembeli', 'ikan'])->latest('tanggal_pesanan')->paginate(8);
        return view('roles.pengelola.dashboard', compact('pesananMasuk', 'totalPenjualan', 'sisaStok', 'pesanans'));
    }
}
