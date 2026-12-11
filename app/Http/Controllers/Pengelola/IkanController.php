<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Ikan;
use App\Models\Nelayan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class IkanController extends Controller
{
    public function index()
    {
        $ikans = Ikan::with('nelayan')->where('id_pengelola', Auth::id())->latest()->paginate(10);
        return view('roles.pengelola.ikan.index', compact('ikans'));
    }
    public function create()
    {
        $nelayans = Nelayan::where('id_pengelola', Auth::id())->get();
        return view('roles.pengelola.ikan.form', compact('nelayans'));
    }
    public function store(Request $r)
    {
        $d = $r->validate(['id_nelayan' => 'required|exists:nelayan,id_nelayan', 'nama_ikan' => 'required|string|max:100', 'jenis_ikan' => 'required|string|max:100', 'harga_per_kg' => 'required|numeric|min:0.01', 'stok' => 'required|numeric|min:0', 'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', 'deskripsi' => 'nullable|string']);
        if (!Nelayan::where('id_nelayan', $d['id_nelayan'])->where('id_pengelola', Auth::id())->exists()) return back()->withInput()->with('error', 'Nelayan yang dipilih bukan milik akun Pengelola ini.');
        $d['id_pengelola'] = Auth::id();
        if ($r->hasFile('foto')) $d['foto'] = $r->file('foto')->store('ikan', 'public');
        Ikan::create($d);
        return redirect()->route('pengelola.ikan.index')->with('success', 'Data ikan ditambahkan.');
    }
    public function edit(Ikan $ikan)
    {
        $this->own($ikan);
        $nelayans = Nelayan::where('id_pengelola', Auth::id())->get();
        return view('roles.pengelola.ikan.form', compact('ikan', 'nelayans'));
    }
    public function update(Request $r, Ikan $ikan)
    {
        $this->own($ikan);
        $d = $r->validate(['id_nelayan' => 'required|exists:nelayan,id_nelayan', 'nama_ikan' => 'required|string|max:100', 'jenis_ikan' => 'required|string|max:100', 'harga_per_kg' => 'required|numeric|min:0.01', 'stok' => 'required|numeric|min:0', 'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', 'deskripsi' => 'nullable|string']);
        if (!Nelayan::where('id_nelayan', $d['id_nelayan'])->where('id_pengelola', Auth::id())->exists()) return back()->withInput()->with('error', 'Nelayan yang dipilih bukan milik akun Pengelola ini.');
        if ($r->hasFile('foto')) {
            if ($ikan->foto) Storage::disk('public')->delete($ikan->foto);
            $d['foto'] = $r->file('foto')->store('ikan', 'public');
        }
        $ikan->update($d);
        return redirect()->route('pengelola.ikan.index')->with('success', 'Data ikan diperbarui.');
    }
    public function destroy(Ikan $ikan)
    {
        $this->own($ikan);
        if ($ikan->pesanan()->exists()) return back()->with('error', 'Ikan tidak dapat dihapus karena sudah memiliki riwayat pesanan.');
        $ikan->delete();
        return back()->with('success', 'Data ikan dihapus.');
    }
    private function own(Ikan $ikan)
    {
        abort_unless((int)$ikan->id_pengelola === (int)Auth::id(), 404);
    }
}
