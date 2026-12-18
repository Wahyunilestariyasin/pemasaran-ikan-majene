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
        $ikanPengelola = Ikan::where('id_pengelola', Auth::id());
        $ikanIds = (clone $ikanPengelola)->pluck('id_ikan');

        $pesananPengelola = Pesanan::whereIn('id_ikan', $ikanIds);

        $pesananMasuk = (clone $pesananPengelola)
            ->where('status_pesanan', 'Menunggu Konfirmasi')
            ->count();

        $totalPenjualan = (clone $pesananPengelola)
            ->where('status_pesanan', 'Selesai')
            ->sum('total_harga');

        $sisaStok = (clone $ikanPengelola)->sum('stok');

        $pesanans = (clone $pesananPengelola)
            ->with(['pembeli', 'ikan'])
            ->latest('tanggal_pesanan')
            ->take(3)
            ->get();

        return view('roles.pengelola.dashboard', compact(
            'pesananMasuk',
            'totalPenjualan',
            'sisaStok',
            'pesanans'
        ));
    }
}