@extends('roles.layout') @section('title', 'Data Ikan') @section('content')<div class="d-flex justify-content-between">
    <h3>Data Ikan</h3><a class="btn btn-primary" href="{{ route('pengelola.ikan.create') }}">Tambah Ikan</a>
</div>
<div class="table-responsive mt-3">
    <table class="table bg-white">
        <thead>
            <tr>
                <th>Foto</th>
                <th>Nama</th>
                <th>Jenis</th>
                <th>Nelayan</th>
                <th>Harga/kg</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ikans as $i)
                <tr>
                    <td>
                        @if ($i->foto)
                            <img src="{{ asset('storage/' . $i->foto) }}" alt="{{ $i->nama_ikan }}" width="64"
                            height="48" style="object-fit:cover" class="rounded">@else<span
                                class="text-muted small">Belum ada</span>
                        @endif
                    </td>
                    <td>{{ $i->nama_ikan }}</td>
                    <td>{{ $i->jenis_ikan }}</td>
                    <td>{{ $i->nelayan?->nama_nelayan }}</td>
                    <td>Rp {{ number_format($i->harga_per_kg, 0, ',', '.') }}</td>
                    <td>{{ $i->stok }} kg</td>
                    <td><a class="btn btn-sm btn-warning" href="{{ route('pengelola.ikan.edit', $i) }}">Edit</a>
                        <form class="d-inline" method="POST" action="{{ route('pengelola.ikan.destroy', $i) }}"
                            onsubmit="return confirm('Hapus data ikan?')">@csrf @method('DELETE')<button
                                class="btn btn-sm btn-danger">Hapus</button></form>
                    </td>
            </tr>@empty<tr>
                    <td colspan="7">Belum ada data ikan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>{{ $ikans->links() }}@endsection
