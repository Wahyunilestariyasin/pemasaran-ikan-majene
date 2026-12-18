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
        $nelayans = Nelayan::where('id_pengelola', Auth::id())
            ->withCount('ikans')
            ->latest()
            ->paginate(10);

        return view('roles.pengelola.nelayan.index', compact('nelayans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_nelayan' => 'required|string|max:100',
            'alamat' => 'required|string|max:1000',
            'no_kontak' => 'required|string|max:20',
        ]);

        $data['id_pengelola'] = Auth::id();

        Nelayan::create($data);

        return redirect()->route('pengelola.nelayan.index')
            ->with('success', 'Nelayan berhasil ditambahkan.');
    }

    public function update(Request $request, Nelayan $nelayan)
    {
        $this->own($nelayan);

        $data = $request->validate([
            'nama_nelayan' => 'required|string|max:100',
            'alamat' => 'required|string|max:1000',
            'no_kontak' => 'required|string|max:20',
        ]);

        $nelayan->update($data);

        return redirect()->route('pengelola.nelayan.index')
            ->with('success', 'Data nelayan berhasil diperbarui.');
    }

    public function destroy(Nelayan $nelayan)
    {
        $this->own($nelayan);

        $jumlahIkan = $nelayan->ikans()->count();

        if ($jumlahIkan > 0) {
            return redirect()->route('pengelola.nelayan.index')
                ->with('hapus_ditolak', [
                    'nama' => $nelayan->nama_nelayan,
                    'jumlah' => $jumlahIkan,
                ]);
        }

        $nelayan->delete();

        return redirect()->route('pengelola.nelayan.index')
            ->with('success', 'Data nelayan berhasil dihapus.');
    }

    private function own(Nelayan $nelayan)
    {
        abort_unless(
            (int) $nelayan->id_pengelola === (int) Auth::id(),
            404
        );
    }
}
