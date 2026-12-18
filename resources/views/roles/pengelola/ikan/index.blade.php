
@extends('roles.layout')

@section('title', 'Data Ikan')

@section('content')
<style>
    .ikan-page {
        color: #263f4a;
    }

    .ikan-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 28px;
        gap: 15px;
    }

    .ikan-header h3 {
        font-size: 23px;
        font-weight: 800;
        margin: 0;
        color: #193c48;
    }

    .ikan-pengelola {
        color: #7b898e;
        font-size: 13px;
        text-align: right;
    }

    .ikan-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .ikan-description {
        color: #78878c;
        font-size: 13px;
        margin: 0;
    }

    .btn-tambah-ikan {
        background: #1595a5;
        color: white;
        border: none;
        border-radius: 25px;
        padding: 11px 22px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
    }

    .btn-tambah-ikan:hover {
        background: #117d8b;
        color: white;
    }

    .ikan-table-card {
        background: white;
        border-radius: 13px;
        padding: 12px 16px;
        overflow: hidden;
    }

    .ikan-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
        white-space: nowrap;
    }

    .ikan-table thead th {
        color: #6d7c82;
        font-size: 11px;
        font-weight: 800;
        padding: 15px 10px;
        border-bottom: 1px solid #e8edef;
    }

    .ikan-table tbody td {
        color: #344d57;
        font-size: 12px;
        font-weight: 600;
        padding: 12px 10px;
        vertical-align: middle;
        border-bottom: 1px solid #e8edef;
    }

    .ikan-table tbody tr:last-child td {
        border-bottom: none;
    }

    .ikan-foto {
        width: 38px;
        height: 42px;
        object-fit: cover;
        border-radius: 4px;
    }

    .ikan-foto-kosong {
        width: 38px;
        height: 42px;
        border-radius: 4px;
        background: #edf2f3;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #93a2a7;
        font-size: 17px;
    }

    .ikan-nama {
        color: #203f4b;
        font-weight: 800;
    }

    .ikan-harga {
        font-weight: 800;
        color: #203f4b;
    }

    .ikan-stok {
        font-weight: 800;
        color: #203f4b;
    }

    .btn-ubah-ikan {
        background: #e5f3f5;
        color: #168b9b;
        border: none;
        border-radius: 7px;
        padding: 7px 13px;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
    }

    .btn-ubah-ikan:hover {
        background: #cce9ed;
        color: #117887;
    }

    .btn-hapus-ikan {
        background: none;
        border: none;
        color: #d64b4b;
        font-size: 11px;
        font-weight: 700;
        padding: 7px 5px;
    }

    .ikan-empty {
        text-align: center;
        padding: 45px 15px !important;
        color: #829197 !important;
        font-weight: 500 !important;
    }

    .ikan-pagination {
        margin-top: 20px;
    }

    @media (max-width: 768px) {
        .ikan-header,
        .ikan-toolbar {
            align-items: flex-start;
            flex-direction: column;
        }

        .ikan-pengelola {
            text-align: left;
        }

        .ikan-table-card {
            padding: 8px;
        }
    }
</style>

<div class="ikan-page">

    <div class="ikan-header">
        <h3>Data Ikan</h3>

        <div class="ikan-pengelola">
            Pengelola: {{ auth()->user()->name }}
        </div>
    </div>

    <div class="ikan-toolbar">
        <p class="ikan-description">
            Harga dan stok bisa diubah langsung di tabel untuk pembaruan harian.
        </p>

        <a href="{{ route('pengelola.ikan.create') }}"
           class="btn-tambah-ikan">
            + Tambah Ikan
        </a>
    </div>

    <div class="ikan-table-card">
        <div class="table-responsive">
            <table class="ikan-table">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama Ikan</th>
                        <th>Jenis</th>
                        <th>Nelayan Penyedia</th>
                        <th>Harga per kg</th>
                        <th>Stok (kg)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($ikans as $i)
                        <tr>
                            <td>
                                @if ($i->foto)
                                    <img
                                        src="{{ asset('storage/' . $i->foto) }}"
                                        alt="{{ $i->nama_ikan }}"
                                        class="ikan-foto"
                                    >
                                @else
                                    <div class="ikan-foto-kosong">
                                        <i class="bi bi-image"></i>
                                    </div>
                                @endif
                            </td>

                            <td>
                                <span class="ikan-nama">
                                    {{ $i->nama_ikan }}
                                </span>
                            </td>

                            <td>{{ $i->jenis_ikan }}</td>

                            <td>
                                {{ $i->nelayan?->nama_nelayan ?? '-' }}
                            </td>

                            <td>
                                <span class="ikan-harga">
                                    Rp {{ number_format($i->harga_per_kg, 0, ',', '.') }}
                                </span>
                            </td>

                            <td>
                                <span class="ikan-stok">
                                    {{ number_format($i->stok, 0, ',', '.') }}
                                </span>
                            </td>

                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <a
                                        href="{{ route('pengelola.ikan.edit', $i) }}"
                                        class="btn-ubah-ikan"
                                    >
                                        Ubah
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('pengelola.ikan.destroy', $i) }}"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus data ikan ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn-hapus-ikan"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="ikan-empty">
                                <i class="bi bi-fish fs-3 d-block mb-2"></i>
                                Belum ada data ikan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="ikan-pagination">
        {{ $ikans->links() }}
    </div>

</div>
@endsection
