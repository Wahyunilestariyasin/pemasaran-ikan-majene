<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Ikan;
use Illuminate\Http\Request;

/**
 * Query katalog ikan (pencarian, filter, urutan) yang dipakai bersama
 * oleh katalog pengunjung dan katalog pembeli.
 */
trait MengambilKatalog
{
    protected function dataKatalog(Request $request): array
    {
        $query = Ikan::with(['pengelola', 'nelayan'])->where('stok', '>', 0);
        if ($request->filled('cari')) {
            $keyword = trim($request->string('cari')->toString());
            $query->where(fn ($q) => $q->where('nama_ikan', 'like', "%{$keyword}%")->orWhere('jenis_ikan', 'like', "%{$keyword}%"));
        }
        if ($request->filled('jenis')) $query->where('jenis_ikan', $request->jenis);
        if ($request->filled('titik_kumpul')) $query->whereHas('pengelola', fn ($q) => $q->where('nama_titik_kumpul', 'like', '%' . $request->titik_kumpul . '%'));
        if ($request->filled('harga_min')) $query->where('harga_per_kg', '>=', $request->harga_min);
        if ($request->filled('harga_max')) $query->where('harga_per_kg', '<=', $request->harga_max);
        match ($request->input('urut')) {
            'termurah' => $query->orderBy('harga_per_kg'),
            'termahal' => $query->orderByDesc('harga_per_kg'),
            default => $query->latest(),
        };

        return [
            'ikans' => $query->paginate(12)->withQueryString(),
            'jenisIkan' => Ikan::query()->where('stok', '>', 0)->distinct()->orderBy('jenis_ikan')->pluck('jenis_ikan'),
        ];
    }
}
