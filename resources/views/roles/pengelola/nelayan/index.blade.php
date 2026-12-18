
@extends('roles.layout')

@section('title', 'Data Nelayan')

@section('content')
<style>
    .nelayan-page {
        color: #263f4a;
        padding-bottom: 30px;
    }

    .nelayan-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }

    .nelayan-header h3 {
        font-size: 23px;
        font-weight: 800;
        color: #193c48;
        margin: 0;
    }

    .nelayan-pengelola {
        font-size: 12px;
        color: #7b898e;
    }

    .nelayan-subtitle {
        font-size: 12px;
        color: #78878c;
        margin-bottom: 20px;
    }

    .nelayan-toolbar {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 18px;
    }

    .btn-tambah-nelayan {
        background: #1595a5;
        color: white;
        border: none;
        border-radius: 20px;
        padding: 10px 19px;
        font-size: 12px;
        font-weight: 800;
    }

    .btn-tambah-nelayan:hover {
        background: #117d8b;
        color: white;
    }

    .nelayan-table-card {
        background: white;
        border-radius: 12px;
        padding: 10px 15px;
        overflow: hidden;
    }

    .nelayan-table {
        width: 100%;
        border-collapse: collapse;
        white-space: nowrap;
        margin: 0;
    }

    .nelayan-table thead th {
        color: #687a81;
        font-size: 11px;
        font-weight: 800;
        padding: 14px 10px;
        border-bottom: 1px solid #e9eef0;
    }

    .nelayan-table tbody td {
        color: #344d57;
        font-size: 11px;
        font-weight: 600;
        padding: 14px 10px;
        border-bottom: 1px solid #edf0f1;
        vertical-align: middle;
    }

    .nelayan-table tbody tr:last-child td {
        border-bottom: none;
    }

    .nelayan-name {
        color: #203f4b;
        font-weight: 800;
    }

    .nelayan-count {
        font-weight: 800;
        color: #263f4a;
    }

    .btn-ubah-nelayan {
        background: #e4f3f5;
        color: #168b9b;
        border: none;
        border-radius: 6px;
        padding: 6px 12px;
        font-size: 10px;
        font-weight: 800;
    }

    .btn-ubah-nelayan:hover {
        background: #cce9ed;
        color: #117987;
    }

    .btn-hapus-nelayan {
        background: none;
        border: none;
        color: #d34d4d;
        font-size: 10px;
        font-weight: 800;
        padding: 6px 5px;
    }

    .nelayan-empty {
        text-align: center;
        color: #87969b !important;
        padding: 35px !important;
    }

    .nelayan-footer {
        font-size: 10px;
        color: #829197;
        margin-top: 12px;
    }

    .nelayan-modal .modal-content {
        border: none;
        border-radius: 12px;
        padding: 10px;
    }

    .nelayan-modal .modal-header {
        border: none;
        padding: 15px 18px 5px;
    }

    .nelayan-modal .modal-title {
        font-size: 17px;
        font-weight: 800;
        color: #203f4b;
    }

    .nelayan-modal .modal-subtitle {
        font-size: 11px;
        color: #849196;
        margin-top: 3px;
    }

    .nelayan-modal .modal-body {
        padding: 15px 18px;
    }

    .nelayan-modal .form-label {
        font-size: 11px;
        font-weight: 800;
        color: #263f4a;
        margin-bottom: 7px;
    }

    .nelayan-modal .form-control {
        background: #f1f5f6;
        border: 1px solid transparent;
        border-radius: 7px;
        padding: 11px 12px;
        font-size: 11px;
    }

    .nelayan-modal .form-control:focus {
        background: white;
        border-color: #1595a5;
        box-shadow: 0 0 0 2px rgba(21, 149, 165, .12);
    }

    .nelayan-modal .form-control.is-invalid {
        background: #fff0f0;
        border-color: #e58b8b;
    }

    .nelayan-modal .invalid-feedback {
        font-size: 10px;
        font-weight: 600;
    }

    .nelayan-modal .modal-footer {
        border: none;
        padding: 5px 18px 15px;
        display: flex;
        gap: 10px;
    }

    .btn-modal-batal,
    .btn-modal-simpan {
        flex: 1;
        border: none;
        border-radius: 7px;
        padding: 10px;
        font-size: 11px;
        font-weight: 800;
    }

    .btn-modal-batal {
        background: #f1f5f6;
        color: #344d57;
    }

    .btn-modal-simpan {
        background: #1595a5;
        color: white;
    }

    .btn-modal-simpan:hover {
        background: #117d8b;
    }

    .nelayan-delete-modal .modal-content {
        border: none;
        border-radius: 12px;
        padding: 12px;
    }

    .nelayan-delete-modal .modal-title {
        font-size: 16px;
        font-weight: 800;
        color: #203f4b;
    }

    .nelayan-delete-modal p {
        font-size: 12px;
        color: #52666d;
        margin-top: 10px;
    }

    @media (max-width: 768px) {
        .nelayan-header {
            align-items: flex-start;
            flex-direction: column;
            gap: 7px;
        }

        .nelayan-toolbar {
            justify-content: flex-start;
        }

        .nelayan-table-card {
            padding: 8px;
        }
    }
</style>

<div class="nelayan-page">

    {{-- HEADER --}}
    <div class="nelayan-header">
        <h3>Data Nelayan</h3>

        <div class="nelayan-pengelola">
            Pengelola: {{ auth()->user()->name }}
        </div>
    </div>

    <p class="nelayan-subtitle">
        Nelayan penyedia ikan untuk pencatatan pasokan.
    </p>

    {{-- TOMBOL TAMBAH --}}
    <div class="nelayan-toolbar">
        <button
            type="button"
            class="btn-tambah-nelayan"
            data-bs-toggle="modal"
            data-bs-target="#modalTambahNelayan"
        >
            + Tambah Nelayan
        </button>
    </div>

    {{-- TABEL --}}
    <div class="nelayan-table-card">
        <div class="table-responsive">
            <table class="nelayan-table">
                <thead>
                    <tr>
                        <th>Nama Nelayan</th>
                        <th>Alamat</th>
                        <th>Kontak</th>
                        <th>Jumlah Ikan Terkait</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($nelayans as $n)
                        <tr>
                            <td>
                                <span class="nelayan-name">
                                    {{ $n->nama_nelayan }}
                                </span>
                            </td>

                            <td>{{ $n->alamat }}</td>

                            <td>{{ $n->no_kontak }}</td>

                            <td>
                                <span class="nelayan-count">
                                    {{ $n->ikans_count }} Ikan
                                </span>
                            </td>

                            <td>
                                <div class="d-flex align-items-center gap-2">

                                    <button
                                        type="button"
                                        class="btn-ubah-nelayan"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalUbahNelayan{{ $n->id_nelayan }}"
                                    >
                                        Ubah
                                    </button>

                                    <form
                                        method="POST"
                                        action="{{ route('pengelola.nelayan.destroy', $n) }}"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus nelayan ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn-hapus-nelayan"
                                        >
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="nelayan-empty">
                                Belum ada data nelayan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <p class="nelayan-footer">
        Nelayan tidak memiliki akun; data ini hanya untuk pencatatan pasokan.
    </p>

    <div class="mt-3">
        {{ $nelayans->links() }}
    </div>

</div>

{{-- MODAL TAMBAH NELAYAN --}}
<div
    class="modal fade nelayan-modal"
    id="modalTambahNelayan"
    tabindex="-1"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered" style="max-width: 430px;">
        <div class="modal-content">

            <div class="modal-header">
                <div>
                    <h5 class="modal-title">Tambah Nelayan</h5>
                    <p class="modal-subtitle">
                        Data ini hanya untuk pencatatan pasokan.
                    </p>
                </div>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Tutup"
                ></button>
            </div>

            <form
                method="POST"
                action="{{ route('pengelola.nelayan.store') }}"
                novalidate
            >
                @csrf

                <input type="hidden" name="_form_modal" value="tambah">

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label" for="tambah_nama">
                            Nama nelayan
                        </label>

                        <input
                            type="text"
                            id="tambah_nama"
                            name="nama_nelayan"
                            class="form-control @if($errors->has('nama_nelayan') && old('_form_modal') === 'tambah') is-invalid @endif"
                            placeholder="Contoh: Kelompok Nelayan Banggae"
                            value="{{ old('_form_modal') === 'tambah' ? old('nama_nelayan') : '' }}"
                            maxlength="100"
                            required
                        >

                        @if($errors->has('nama_nelayan') && old('_form_modal') === 'tambah')
                            <div class="invalid-feedback">
                                {{ $errors->first('nama_nelayan') }}
                            </div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="tambah_alamat">
                            Alamat
                        </label>

                        <input
                            type="text"
                            id="tambah_alamat"
                            name="alamat"
                            class="form-control @if($errors->has('alamat') && old('_form_modal') === 'tambah') is-invalid @endif"
                            placeholder="Contoh: Pesisir Banggae, Majene"
                            value="{{ old('_form_modal') === 'tambah' ? old('alamat') : '' }}"
                            required
                        >

                        @if($errors->has('alamat') && old('_form_modal') === 'tambah')
                            <div class="invalid-feedback">
                                {{ $errors->first('alamat') }}
                            </div>
                        @endif
                    </div>

                    <div class="mb-2">
                        <label class="form-label" for="tambah_kontak">
                            Kontak
                        </label>

                        <input
                            type="text"
                            id="tambah_kontak"
                            name="no_kontak"
                            class="form-control @if($errors->has('no_kontak') && old('_form_modal') === 'tambah') is-invalid @endif"
                            placeholder="Contoh: +62 813-0000-0000"
                            value="{{ old('_form_modal') === 'tambah' ? old('no_kontak') : '' }}"
                            maxlength="20"
                            required
                        >

                        @if($errors->has('no_kontak') && old('_form_modal') === 'tambah')
                            <div class="invalid-feedback">
                                {{ $errors->first('no_kontak') }}
                            </div>
                        @endif
                    </div>

                </div>

                <div class="modal-footer">
                    <button
                        type="button"
                        class="btn-modal-batal"
                        data-bs-dismiss="modal"
                    >
                        Batal
                    </button>

                    <button type="submit" class="btn-modal-simpan">
                        Simpan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

{{-- MODAL UBAH NELAYAN --}}
@foreach ($nelayans as $n)
    <div
        class="modal fade nelayan-modal"
        id="modalUbahNelayan{{ $n->id_nelayan }}"
        tabindex="-1"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-dialog-centered" style="max-width: 430px;">
            <div class="modal-content">

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title">Ubah Nelayan</h5>
                        <p class="modal-subtitle">
                            Data ini hanya untuk pencatatan pasokan.
                        </p>
                    </div>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Tutup"
                    ></button>
                </div>

                <form
                    method="POST"
                    action="{{ route('pengelola.nelayan.update', $n) }}"
                    novalidate
                >
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="_form_modal" value="ubah">
                    <input type="hidden" name="_nelayan_id" value="{{ $n->id_nelayan }}">

                    @php
                        $isModalEditError =
                            old('_form_modal') === 'ubah'
                            && (string) old('_nelayan_id') === (string) $n->id_nelayan;
                    @endphp

                    <div class="modal-body">

                        <div class="mb-3">
                            <label
                                class="form-label"
                                for="ubah_nama_{{ $n->id_nelayan }}"
                            >
                                Nama nelayan
                            </label>

                            <input
                                type="text"
                                id="ubah_nama_{{ $n->id_nelayan }}"
                                name="nama_nelayan"
                                class="form-control @if($isModalEditError && $errors->has('nama_nelayan')) is-invalid @endif"
                                value="{{ $isModalEditError ? old('nama_nelayan') : $n->nama_nelayan }}"
                                maxlength="100"
                                required
                            >

                            @if($isModalEditError && $errors->has('nama_nelayan'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('nama_nelayan') }}
                                </div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label
                                class="form-label"
                                for="ubah_alamat_{{ $n->id_nelayan }}"
                            >
                                Alamat
                            </label>

                            <input
                                type="text"
                                id="ubah_alamat_{{ $n->id_nelayan }}"
                                name="alamat"
                                class="form-control @if($isModalEditError && $errors->has('alamat')) is-invalid @endif"
                                value="{{ $isModalEditError ? old('alamat') : $n->alamat }}"
                                required
                            >

                            @if($isModalEditError && $errors->has('alamat'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('alamat') }}
                                </div>
                            @endif
                        </div>

                        <div class="mb-2">
                            <label
                                class="form-label"
                                for="ubah_kontak_{{ $n->id_nelayan }}"
                            >
                                Kontak
                            </label>

                            <input
                                type="text"
                                id="ubah_kontak_{{ $n->id_nelayan }}"
                                name="no_kontak"
                                class="form-control @if($isModalEditError && $errors->has('no_kontak')) is-invalid @endif"
                                value="{{ $isModalEditError ? old('no_kontak') : $n->no_kontak }}"
                                maxlength="20"
                                required
                            >

                            @if($isModalEditError && $errors->has('no_kontak'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('no_kontak') }}
                                </div>
                            @endif
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button
                            type="button"
                            class="btn-modal-batal"
                            data-bs-dismiss="modal"
                        >
                            Batal
                        </button>

                        <button type="submit" class="btn-modal-simpan">
                            Simpan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endforeach

{{-- MODAL PERINGATAN PENGHAPUSAN --}}
@if (session('hapus_ditolak'))
    <div
        class="modal fade nelayan-delete-modal"
        id="modalHapusDitolak"
        tabindex="-1"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-dialog-centered" style="max-width: 430px;">
            <div class="modal-content">

                <div class="modal-body p-3">
                    <h5 class="modal-title">
                        Nelayan tidak dapat dihapus
                    </h5>

                    <p>
                        Nelayan
                        <strong>{{ session('hapus_ditolak.nama') }}</strong>
                        masih terhubung dengan
                        <strong>{{ session('hapus_ditolak.jumlah') }} data ikan</strong>
                        dan tidak dapat dihapus.
                    </p>

                    <p>
                        Ubah atau hapus data ikan terkait terlebih dahulu.
                    </p>

                    <div class="d-flex gap-2 mt-4">
                        <button
                            type="button"
                            class="btn-modal-batal"
                            data-bs-dismiss="modal"
                        >
                            Tutup
                        </button>

                        <a
                            href="{{ route('pengelola.ikan.index') }}"
                            class="btn-modal-simpan text-center text-decoration-none"
                        >
                            Lihat Data Ikan
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if ($errors->any() && old('_form_modal') === 'tambah')
            new bootstrap.Modal(
                document.getElementById('modalTambahNelayan')
            ).show();
        @elseif ($errors->any() && old('_form_modal') === 'ubah' && old('_nelayan_id'))
            const modalEdit = document.getElementById(
                'modalUbahNelayan{{ old('_nelayan_id') }}'
            );

            if (modalEdit) {
                new bootstrap.Modal(modalEdit).show();
            }
        @endif

        @if (session('hapus_ditolak'))
            new bootstrap.Modal(
                document.getElementById('modalHapusDitolak')
            ).show();
        @endif
    });
</script>
@endsection
