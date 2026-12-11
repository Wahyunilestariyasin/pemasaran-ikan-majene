<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $base = Pesanan::where('id_pengguna', Auth::id());
        $totalPesanan = (clone $base)->count();
        $menungguKonfirmasi = (clone $base)->where('status_pesanan', 'Menunggu Konfirmasi')->count();
        $pesananSelesai = (clone $base)->where('status_pesanan', 'Selesai')->count();
        $pesanans = (clone $base)->with('ikan')->latest('tanggal_pesanan')->limit(5)->get();
        return view('roles.pembeli.dashboard', compact('totalPesanan', 'menungguKonfirmasi', 'pesananSelesai', 'pesanans'));
    }
}
