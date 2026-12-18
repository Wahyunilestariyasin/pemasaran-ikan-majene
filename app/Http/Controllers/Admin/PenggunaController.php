<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengguna::query();

        // Pencarian nama, username, dan email
        if ($request->filled('cari')) {
            $kataKunci = $request->cari;

            $query->where(function ($q) use ($kataKunci) {
                $q->where('nama', 'like', '%' . $kataKunci . '%')
                    ->orWhere('username', 'like', '%' . $kataKunci . '%')
                    ->orWhere('email', 'like', '%' . $kataKunci . '%');
            });
        }

        // Filter berdasarkan peran
        if ($request->role === 'menunggu') {
            $query->where('role', 'pengelola')
                ->where('status_akun', 'menunggu_persetujuan');
        } elseif ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Filter berdasarkan status akun
        if ($request->filled('status')) {
            $query->where('status_akun', $request->status);
        }

        // Daftar pengguna
        $penggunas = $query
            ->orderByDesc('id_pengguna')
            ->paginate(10)
            ->withQueryString();

        // Statistik jumlah pengguna
        $jumlahSemua = Pengguna::count();

        $jumlahPembeli = Pengguna::where('role', 'pembeli')->count();

        $jumlahPengelola = Pengguna::where('role', 'pengelola')->count();

        $jumlahAdmin = Pengguna::where('role', 'admin')->count();

        $jumlahMenunggu = Pengguna::where('role', 'pengelola')
            ->where('status_akun', 'menunggu_persetujuan')
            ->count();

        // Pengguna yang dipilih untuk ditampilkan pada panel detail
        $selectedPengguna = null;

        if ($request->filled('pilih')) {
            $selectedPengguna = $penggunas->getCollection()
                ->firstWhere('id_pengguna', (int) $request->pilih);
        }

        // Jika belum memilih pengguna, pilih pengguna pertama
        if (!$selectedPengguna) {
            $selectedPengguna = $penggunas->first();
        }

        return view('roles.admin.pengguna.index', compact(
            'penggunas',
            'selectedPengguna',
            'jumlahSemua',
            'jumlahPembeli',
            'jumlahPengelola',
            'jumlahAdmin',
            'jumlahMenunggu'
        ));
    }

    public function show(Pengguna $pengguna)
    {
        return view('roles.admin.pengguna.show', compact('pengguna'));
    }

    public function approve(Pengguna $pengguna)
    {
        abort_unless(
            $pengguna->role === 'pengelola' &&
            $pengguna->status_akun === 'menunggu_persetujuan',
            404
        );

        $pengguna->update([
            'status_akun' => 'aktif'
        ]);

        return back()->with('success', 'Akun Pengelola berhasil disetujui.');
    }

    public function reject(Pengguna $pengguna)
    {
        abort_unless(
            $pengguna->role === 'pengelola' &&
            $pengguna->status_akun === 'menunggu_persetujuan',
            404
        );

        $pengguna->update([
            'status_akun' => 'ditolak'
        ]);

        return back()->with('success', 'Pendaftaran Pengelola berhasil ditolak.');
    }

    public function toggle(Pengguna $pengguna)
    {
        if ((int) $pengguna->id_pengguna === (int) Auth::id()) {
            return back()->with('error', 'Admin tidak dapat menonaktifkan akunnya sendiri.');
        }

        if (!in_array($pengguna->status_akun, ['aktif', 'nonaktif'], true)) {
            return back()->with('error', 'Status akun ini hanya dapat diubah melalui proses persetujuan.');
        }

        $pengguna->update([
            'status_akun' => $pengguna->status_akun === 'aktif'
                ? 'nonaktif'
                : 'aktif'
        ]);

        return back()->with('success', 'Status akun berhasil diperbarui.');
    }

    public function destroy(Pengguna $pengguna)
    {
        if ((int) $pengguna->id_pengguna === (int) Auth::id()) {
            return back()->with('error', 'Admin tidak dapat menghapus akunnya sendiri.');
        }

        if (
            $pengguna->pesanan()->exists() ||
            $pengguna->nelayans()->exists() ||
            $pengguna->ikans()->exists()
        ) {
            return back()->with(
                'error',
                'Pengguna tidak dapat dihapus karena masih memiliki data terkait.'
            );
        }

        $pengguna->delete();

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
