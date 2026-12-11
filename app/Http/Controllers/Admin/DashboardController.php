<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use App\Models\Pesanan;

class DashboardController extends Controller
{
    public function index()
    {
        $penggunaAktif = Pengguna::where('status_akun', 'aktif')->count();
        $totalTransaksi = Pesanan::count();
        $menunggu = Pengguna::where('role', 'pengelola')->where('status_akun', 'menunggu_persetujuan')->count();
        return view('roles.admin.dashboard', compact('penggunaAktif', 'totalTransaksi', 'menunggu'));
    }
}
