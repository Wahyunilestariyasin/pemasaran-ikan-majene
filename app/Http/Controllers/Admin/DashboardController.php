<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use App\Models\Pesanan;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $penggunaAktif = Pengguna::where('status_akun', 'aktif')->count();
        $menunggu = Pengguna::where('role', 'pengelola')
            ->where('status_akun', 'menunggu_persetujuan')
            ->count();

        $jumlahPerStatus = Pesanan::query()
            ->select('status_pesanan', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('status_pesanan')
            ->pluck('jumlah', 'status_pesanan');

        $totalPesanan = (int) $jumlahPerStatus->sum();
        $pesananMenunggu = (int) ($jumlahPerStatus['Menunggu Konfirmasi'] ?? 0);
        $pesananDikonfirmasi = (int) ($jumlahPerStatus['Dikonfirmasi'] ?? 0);
        $pesananSelesai = (int) ($jumlahPerStatus['Selesai'] ?? 0);
        $pesananDibatalkan = (int) Pesanan::whereIn('status_pesanan', [
            'Dibatalkan', 'Ditolak', 'Kedaluwarsa', 'Gagal',
        ])->count();

        // Pendapatan hanya berasal dari pesanan yang benar-benar berstatus Selesai.
        $totalPendapatan = (float) Pesanan::where('status_pesanan', 'Selesai')
            ->sum('total_harga');

        return view('roles.admin.dashboard', compact(
            'penggunaAktif',
            'menunggu',
            'totalPesanan',
            'pesananMenunggu',
            'pesananDikonfirmasi',
            'pesananSelesai',
            'pesananDibatalkan',
            'totalPendapatan'
        ));
    }
}
