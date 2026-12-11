<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Services\PesananService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::with(['pembeli', 'ikan'])->whereHas('ikan', fn($q) => $q->where('id_pengelola', Auth::id()))->latest('tanggal_pesanan')->paginate(12);
        return view('roles.pengelola.pesanan.index', compact('pesanans'));
    }
    public function show(Pesanan $pesanan)
    {
        $pesanan->load(['pembeli', 'ikan.nelayan', 'riwayat.pengguna']);
        abort_unless((int)$pesanan->ikan->id_pengelola === (int)Auth::id(), 404);
        return view('roles.pengelola.pesanan.show', compact('pesanan'));
    }
    public function update(Request $r, Pesanan $pesanan, PesananService $service)
    {
        $pesanan->load('ikan');
        abort_unless((int)$pesanan->ikan->id_pengelola === (int)Auth::id(), 404);
        $d = $r->validate(['status_pesanan' => 'required|in:Dikonfirmasi,Ditolak,Selesai,Gagal', 'keterangan' => 'nullable|string|max:1000']);
        if ($d['status_pesanan'] === 'Ditolak' && blank($d['keterangan'] ?? null)) return back()->withErrors(['keterangan' => 'Alasan penolakan wajib diisi.']);
        if (in_array($d['status_pesanan'], ['Selesai', 'Gagal'], true) && !$r->boolean('konfirmasi')) return back()->with('error', 'Konfirmasi tindakan terlebih dahulu.');
        $service->ubahStatus($pesanan, $d['status_pesanan'], Auth::id(), $d['keterangan'] ?? null);
        return back()->with('success', 'Status pesanan diperbarui.');
    }
}
