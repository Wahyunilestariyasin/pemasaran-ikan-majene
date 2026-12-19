<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MengambilKatalog;
use App\Models\Ikan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IkanController extends Controller
{
    use MengambilKatalog;

    /** Katalog untuk pengunjung (guest): hanya melihat informasi, pemesanan mengharuskan login. */
    public function index(Request $request)
    {
        if ($user = $request->user()) {
            return redirect()->route(strtolower($user->role) === 'pembeli' ? 'pembeli.katalog' : strtolower($user->role) . '.dashboard');
        }
        return view('katalog.index', $this->dataKatalog($request));
    }

    public function show(Ikan $ikan)
    {
        $ikan->load(['pengelola', 'nelayan']);
        $role = Auth::check() ? strtolower(Auth::user()->role) : null;
        if ($role === 'pembeli') {
            return view('roles.pembeli.pesanan.show', compact('ikan'));
        }
        $kembali = match ($role) {
            null => route('katalog'),
            'pembeli' => route('pembeli.katalog'),
            default => route($role . '.dashboard'),
        };
        return view('ikan.show', compact('ikan', 'kembali'));
    }
}
