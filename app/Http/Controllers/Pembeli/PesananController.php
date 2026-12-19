<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Services\PesananService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    private const STATUS_AKTIF = ['Menunggu Konfirmasi', 'Dikonfirmasi'];
    private const STATUS_RIWAYAT = ['Selesai', 'Ditolak', 'Dibatalkan', 'Kedaluwarsa', 'Gagal'];
    private const STATUS_SEMUA = [...self::STATUS_AKTIF, ...self::STATUS_RIWAYAT];

    /** Pesanan Saya: semua pesanan (aktif dan riwayat) dalam satu halaman. */
    public function index(Request $request)
    {
        return $this->daftar($request, self::STATUS_SEMUA, 'Pesanan Saya', 'Pantau status pesanan Anda.', 'pembeli.pesanan.index');
    }

    /** Rute lama dipertahankan agar tautan lama tidak rusak. */
    public function riwayat()
    {
        return redirect()->route('pembeli.pesanan.index');
    }
    private function daftar(Request $request, array $statuses, string $judul, string $keterangan, string $routeName)
    {
        $query = Pesanan::with('ikan.pengelola')->where('id_pengguna', Auth::id())->whereIn('status_pesanan', $statuses);
        if ($request->filled('status') && in_array($request->status, $statuses, true)) $query->where('status_pesanan', $request->status);
        $pesanans = $query->latest('tanggal_pesanan')->paginate(10)->withQueryString();
        return view('roles.pembeli.pesanan.index', compact('pesanans', 'statuses', 'judul', 'keterangan', 'routeName'));
    }
    public function store(Request $request, PesananService $service)
    {
        $data = $request->validate(['id_ikan' => 'required|exists:ikan,id_ikan', 'jumlah_kg' => ['required', 'numeric', 'min:0.5', 'regex:/^\d+(?:\.0|\.5)?$/']]);
        $service->buat(Auth::id(), (int)$data['id_ikan'], (float)$data['jumlah_kg']);
        return redirect()->route('pembeli.pesanan.index')->with('success', 'Pesanan berhasil dibuat. Menunggu konfirmasi maksimal 1 jam.');
    }
    public function cancel(Pesanan $pesanan, PesananService $service)
    {
        abort_unless((int)$pesanan->id_pengguna === (int)Auth::id(), 404);
        $service->ubahStatus($pesanan, 'Dibatalkan', Auth::id(), 'Dibatalkan oleh pembeli.');
        return back()->with('success', 'Pesanan dibatalkan dan stok dikembalikan.');
    }
    public function show(Pesanan $pesanan)
    {
        abort_unless((int)$pesanan->id_pengguna === (int)Auth::id(), 404);
        $pesanan->load('ikan.nelayan', 'ikan.pengelola', 'riwayat');
        $kontakTersedia = $pesanan->status_pesanan === 'Dikonfirmasi';
        return view('roles.pembeli.pesanan.show', compact('pesanan', 'kontakTersedia'));
    }
    public function status(Pesanan $pesanan)
    {
        abort_unless((int)$pesanan->id_pengguna === (int)Auth::id(), 404);
        return response()->json(['status' => $pesanan->fresh()->status_pesanan]);
    }
}
