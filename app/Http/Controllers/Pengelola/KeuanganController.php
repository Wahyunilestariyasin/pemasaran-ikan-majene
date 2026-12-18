<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KeuanganController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_akhir' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai'
            ],
        ]);

        $query = Pesanan::query()
            ->where('status_pesanan', 'Selesai')
            ->whereHas('ikan', function ($q) {
                $q->where('id_pengelola', Auth::id());
            });

        if (!empty($validated['tanggal_mulai'])) {
            $query->whereDate(
                'tanggal_pesanan',
                '>=',
                $validated['tanggal_mulai']
            );
        }

        if (!empty($validated['tanggal_akhir'])) {
            $query->whereDate(
                'tanggal_pesanan',
                '<=',
                $validated['tanggal_akhir']
            );
        }

        $totalPendapatan = (clone $query)->sum('total_harga');

        $jumlahTransaksi = (clone $query)->count();

        $pesanans = (clone $query)
            ->with(['pembeli', 'ikan'])
            ->latest('tanggal_pesanan')
            ->paginate(10)
            ->withQueryString();

        return view('roles.pengelola.keuangan.index', compact(
            'totalPendapatan',
            'jumlahTransaksi',
            'pesanans'
        ));
    }
}
