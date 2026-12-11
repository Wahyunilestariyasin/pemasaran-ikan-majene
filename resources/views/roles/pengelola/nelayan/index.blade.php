@extends('roles.layout') @section('title', 'Data Nelayan') @section('content')<h3>
    Data Nelayan</h3>
<form method="POST" action="{{ route('pengelola.nelayan.store') }}" class="card card-body mb-3">@csrf<div class="row g-2">
        <div class="col-md-4"><input class="form-control" name="nama_nelayan" placeholder="Nama nelayan" required></div>
        <div class="col-md-4"><input class="form-control" name="alamat" placeholder="Alamat" required></div>
        <div class="col-md-3"><input class="form-control" name="no_kontak" placeholder="No. kontak" maxlength="20"
                required></div>
        <div class="col-md-1"><button class="btn btn-primary">Tambah</button></div>
    </div>
</form>
<table class="table bg-white">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Kontak</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($nelayans as $n)
            <tr>
                <td>{{ $n->nama_nelayan }}</td>
                <td>{{ $n->alamat }}</td>
                <td>{{ $n->no_kontak }}</td>
                <td>
                    <form method="POST" action="{{ route('pengelola.nelayan.update', $n) }}"
                        class="d-inline-flex gap-1">@csrf @method('PUT')<input name="nama_nelayan"
                            value="{{ $n->nama_nelayan }}" class="form-control form-control-sm" required><input
                            name="alamat" value="{{ $n->alamat }}" class="form-control form-control-sm"
                            required><input name="no_kontak" value="{{ $n->no_kontak }}" maxlength="20"
                            class="form-control form-control-sm" required><button
                            class="btn btn-sm btn-warning">Ubah</button></form>
                    <form method="POST" action="{{ route('pengelola.nelayan.destroy', $n) }}"
                        onsubmit="return confirm('Hapus nelayan?')">@csrf @method('DELETE')<button
                            class="btn btn-sm btn-danger">Hapus</button></form>
                </td>
        </tr>@empty<tr>
                <td colspan="4">Belum ada data nelayan.</td>
            </tr>
        @endforelse
    </tbody>
</table>{{ $nelayans->links() }}@endsection
