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
        if ($request->filled('cari')) $query->where(fn($q) => $q->where('nama', 'like', '%' . $request->cari . '%')->orWhere('email', 'like', '%' . $request->cari . '%')->orWhere('username', 'like', '%' . $request->cari . '%'));
        if ($request->filled('role')) $query->where('role', $request->role);
        if ($request->filled('status')) $query->where('status_akun', $request->status);
        $penggunas = $query->latest()->paginate(15)->withQueryString();
        return view('roles.admin.pengguna.index', compact('penggunas'));
    }
    public function show(Pengguna $pengguna)
    {
        return view('roles.admin.pengguna.show', compact('pengguna'));
    }
    public function approve(Pengguna $pengguna)
    {
        abort_unless($pengguna->role === 'pengelola' && $pengguna->status_akun === 'menunggu_persetujuan', 404);
        $pengguna->update(['status_akun' => 'aktif']);
        return back()->with('success', 'Akun Pengelola disetujui.');
    }
    public function reject(Pengguna $pengguna)
    {
        abort_unless($pengguna->role === 'pengelola' && $pengguna->status_akun === 'menunggu_persetujuan', 404);
        $pengguna->update(['status_akun' => 'ditolak']);
        return back()->with('success', 'Pendaftaran Pengelola ditolak.');
    }
    public function toggle(Pengguna $pengguna)
    {
        if ($pengguna->id_pengguna === Auth::id()) return back()->with('error', 'Admin tidak dapat menonaktifkan akunnya sendiri.');
        if (!in_array($pengguna->status_akun, ['aktif', 'nonaktif'], true)) return back()->with('error', 'Status ini hanya dapat diubah melalui proses persetujuan.');
        $pengguna->update(['status_akun' => $pengguna->status_akun === 'aktif' ? 'nonaktif' : 'aktif']);
        return back()->with('success', 'Status akun diperbarui.');
    }
    public function destroy(Pengguna $pengguna)
    {
        if ($pengguna->id_pengguna === Auth::id()) return back()->with('error', 'Admin tidak dapat menghapus akunnya sendiri.');
        if ($pengguna->pesanan()->exists() || $pengguna->nelayans()->exists() || $pengguna->ikans()->exists()) return back()->with('error', 'Pengguna tidak dapat dihapus karena masih memiliki data terkait.');
        $pengguna->delete();
        return redirect()->route('admin.pengguna.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
