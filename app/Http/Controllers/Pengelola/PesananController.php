<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Services\PesananService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    private function statuses(): array
    {
        return [
            'Menunggu Konfirmasi',
            'Dikonfirmasi',
            'Selesai',
            'Ditolak',
            'Dibatalkan',
            'Kedaluwarsa',
            'Gagal',
        ];
    }

    public function index(Request $request)
    {
        $status = $request->query('status');

        $query = Pesanan::with(['pembeli', 'ikan'])
            ->whereHas('ikan', function ($q) {
                $q->where('id_pengelola', Auth::id());
            });

        if (in_array($status, $this->statuses(), true)) {
            $query->where('status_pesanan', $status);
        } else {
            $status = null;
        }

        $pesanans = $query
            ->latest('tanggal_pesanan')
            ->paginate(10)
            ->withQueryString();

        $jumlahStatus = Pesanan::query()
            ->whereHas('ikan', function ($q) {
                $q->where('id_pengelola', Auth::id());
            })
            ->selectRaw('status_pesanan, COUNT(*) as total')
            ->groupBy('status_pesanan')
            ->pluck('total', 'status_pesanan');

        return view('roles.pengelola.pesanan.index', [
            'pesanans' => $pesanans,
            'statusAktif' => $status,
            'statuses' => $this->statuses(),
            'jumlahStatus' => $jumlahStatus,
        ]);
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load([
            'pembeli',
            'ikan.nelayan',
            'riwayat.pengguna',
        ]);

        abort_unless(
            $pesanan->ikan &&
            (int) $pesanan->ikan->id_pengelola === (int) Auth::id(),
            404
        );

        return view('roles.pengelola.pesanan.show', compact('pesanan'));
    }

    public function update(
        Request $request,
        Pesanan $pesanan,
        PesananService $service
    ) {
        $pesanan->load('ikan');

        abort_unless(
            $pesanan->ikan &&
            (int) $pesanan->ikan->id_pengelola === (int) Auth::id(),
            404
        );

        $data = $request->validate([
            'status_pesanan' => 'required|in:Dikonfirmasi,Ditolak,Selesai,Gagal',
            'keterangan' => 'nullable|string|max:1000',
        ]);

        if (
            $data['status_pesanan'] === 'Ditolak' &&
            blank($data['keterangan'] ?? null)
        ) {
            throw ValidationException::withMessages([
                'keterangan' => 'Alasan penolakan wajib diisi.',
            ]);
        }

        if (
            in_array($data['status_pesanan'], ['Selesai', 'Gagal'], true) &&
            !$request->boolean('konfirmasi')
        ) {
            return back()->with('error', 'Konfirmasi tindakan terlebih dahulu.');
        }

        $service->ubahStatus(
            $pesanan,
            $data['status_pesanan'],
            Auth::id(),
            $data['keterangan'] ?? null
        );

        return redirect()
            ->route('pengelola.pesanan.show', $pesanan)
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
