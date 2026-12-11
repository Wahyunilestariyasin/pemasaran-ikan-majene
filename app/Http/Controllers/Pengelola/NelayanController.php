<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Nelayan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NelayanController extends Controller
{
    public function index()
    {
        $nelayans = Nelayan::where('id_pengelola', Auth::id())->latest()->paginate(10);
        return view('roles.pengelola.nelayan.index', compact('nelayans'));
    }
    public function store(Request $r)
    {
        $d = $r->validate(['nama_nelayan' => 'required|string|max:100', 'alamat' => 'required|string|max:1000', 'no_kontak' => 'required|string|max:20']);
        $d['id_pengelola'] = Auth::id();
        Nelayan::create($d);
        return back()->with('success', 'Nelayan ditambahkan.');
    }
    public function update(Request $r, Nelayan $nelayan)
    {
        $this->own($nelayan);
        $d = $r->validate(['nama_nelayan' => 'required|string|max:100', 'alamat' => 'required|string|max:1000', 'no_kontak' => 'required|string|max:20']);
        $nelayan->update($d);
        return back()->with('success', 'Data nelayan diperbarui.');
    }
    public function destroy(Nelayan $nelayan)
    {
        $this->own($nelayan);
        if ($nelayan->ikans()->exists()) return back()->with('error', 'Nelayan tidak dapat dihapus karena masih digunakan oleh data ikan.');
        $nelayan->delete();
        return back()->with('success', 'Data nelayan dihapus.');
    }
    private function own(Nelayan $n)
    {
        abort_unless((int)$n->id_pengelola === (int)Auth::id(), 404);
    }
}
