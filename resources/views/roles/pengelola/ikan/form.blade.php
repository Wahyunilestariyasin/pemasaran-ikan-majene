
@extends('roles.layout')

@section('title', isset($ikan) ? 'Ubah Ikan' : 'Tambah Ikan')

@section('content')
<style>
    .form-ikan-page {
        color: #263f4a;
    }

    .form-ikan-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }

    .form-ikan-header h3 {
        font-size: 23px;
        font-weight: 800;
        color: #193c48;
        margin: 0;
    }

    .form-ikan-pengelola {
        font-size: 13px;
        color: #7b898e;
    }

    .form-ikan-subtitle {
        color: #78878c;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .form-ikan-card {
        background: white;
        border-radius: 14px;
        padding: 25px;
    }

    .form-ikan-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
    }

    .form-ikan-field {
        margin-bottom: 25px;
    }

    .form-ikan-label {
        display: block;
        font-size: 12px;
        font-weight: 800;
        color: #263f4a;
        margin-bottom: 9px;
    }

    .form-ikan-input,
    .form-ikan-select,
    .form-ikan-textarea {
        width: 100%;
        border: none;
        outline: none;
        background: #f1f5f6;
        border-radius: 9px;
        padding: 13px 14px;
        font-size: 13px;
        color: #344d57;
    }

    .form-ikan-input,
    .form-ikan-select {
        min-height: 43px;
    }

    .form-ikan-input:focus,
    .form-ikan-select:focus,
    .form-ikan-textarea:focus {
        box-shadow: 0 0 0 2px rgba(21, 149, 165, 0.2);
    }

    .form-ikan-textarea {
        min-height: 135px;
        resize: vertical;
    }

    .form-ikan-nelayan {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .form-ikan-add-nelayan {
        font-size: 11px;
        font-weight: 800;
        color: #1595a5;
        text-decoration: none;
        white-space: nowrap;
    }

    .form-ikan-add-nelayan:hover {
        color: #117987;
    }

    .form-ikan-stok-wrapper {
        position: relative;
    }

    .form-ikan-stok-wrapper .form-ikan-input {
        padding-right: 45px;
    }

    .form-ikan-stok-unit {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 12px;
        font-weight: 700;
        color: #71838a;
    }

    .form-ikan-upload {
        min-height: 180px;
        background: #f1f5f6;
        border: 2px dashed transparent;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        text-align: center;
        padding: 20px;
        cursor: pointer;
        transition: 0.2s;
    }

    .form-ikan-upload:hover,
    .form-ikan-upload.dragover {
        border-color: #1595a5;
        background: #edf8f9;
    }

    .form-ikan-upload-icon {
        width: 43px;
        height: 43px;
        border-radius: 50%;
        background: #e1f3f5;
        color: #1595a5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .form-ikan-upload strong {
        font-size: 12px;
        color: #263f4a;
    }

    .form-ikan-upload small {
        color: #78878c;
        font-size: 11px;
        margin-top: 5px;
    }

    .form-ikan-upload-button {
        display: inline-block;
        background: #e1f3f5;
        color: #168b9b;
        border-radius: 8px;
        padding: 9px 17px;
        font-size: 11px;
        font-weight: 800;
        margin-top: 14px;
    }

    .form-ikan-preview {
        max-width: 100%;
        max-height: 130px;
        object-fit: contain;
        border-radius: 8px;
        margin-bottom: 10px;
    }

    .form-ikan-info {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #e5f4f6;
        border-radius: 9px;
        padding: 12px;
        margin-top: 30px;
        color: #31545e;
        font-size: 11px;
        font-weight: 700;
    }

    .form-ikan-info i {
        color: #1595a5;
        font-size: 19px;
    }

    .form-ikan-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 18px;
    }

    .form-ikan-cancel {
        background: #f1f5f6;
        color: #344d57;
        text-decoration: none;
        border-radius: 9px;
        padding: 12px 27px;
        font-size: 12px;
        font-weight: 800;
    }

    .form-ikan-save {
        background: #1595a5;
        color: white;
        border: none;
        border-radius: 9px;
        padding: 12px 30px;
        font-size: 12px;
        font-weight: 800;
    }

    .form-ikan-save:hover {
        background: #117d8b;
    }

    .form-ikan-errors {
        background: #fff0f0;
        color: #b33b3b;
        border-radius: 9px;
        padding: 12px 18px;
        font-size: 12px;
        margin-bottom: 15px;
    }

    @media (max-width: 768px) {
        .form-ikan-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .form-ikan-card {
            padding: 18px;
        }

        .form-ikan-header {
            align-items: flex-start;
            flex-direction: column;
            gap: 8px;
        }
    }
</style>

<div class="form-ikan-page">

    <div class="form-ikan-header">
        <h3>{{ isset($ikan) ? 'Ubah Ikan' : 'Tambah Ikan' }}</h3>

        <div class="form-ikan-pengelola">
            Pengelola: {{ auth()->user()->name }}
        </div>
    </div>

    <p class="form-ikan-subtitle">
        Lengkapi data ikan agar bisa muncul di katalog pembeli.
    </p>

    @if ($errors->any())
        <div class="form-ikan-errors">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        method="POST"
        enctype="multipart/form-data"
        action="{{ isset($ikan) ? route('pengelola.ikan.update', $ikan) : route('pengelola.ikan.store') }}"
    >
        @csrf

        @if (isset($ikan))
            @method('PUT')
        @endif

        <div class="form-ikan-card">

            <div class="form-ikan-grid">

                {{-- KOLOM KIRI --}}
                <div>

                    {{-- 1. Nelayan --}}
                    <div class="form-ikan-field">
                        <div class="form-ikan-nelayan">
                            <label class="form-ikan-label" for="id_nelayan">
                                1. Nelayan penyedia
                            </label>

                            <a href="{{ route('pengelola.nelayan.index') }}"
                               class="form-ikan-add-nelayan">
                                + Tambah nelayan baru
                            </a>
                        </div>

                        <select
                            name="id_nelayan"
                            id="id_nelayan"
                            class="form-ikan-select"
                            required
                        >
                            <option value="">Pilih nelayan</option>

                            @foreach ($nelayans as $n)
                                <option
                                    value="{{ $n->id_nelayan }}"
                                    @selected(old('id_nelayan', $ikan->id_nelayan ?? '') == $n->id_nelayan)
                                >
                                    {{ $n->nama_nelayan }}
                                </option>
                            @endforeach
                        </select>

                        @if ($nelayans->isEmpty())
                            <small class="text-danger d-block mt-2">
                                Belum ada data nelayan. Tambahkan nelayan terlebih dahulu.
                            </small>
                        @endif
                    </div>

                    {{-- 2. Nama ikan --}}
                    <div class="form-ikan-field">
                        <label class="form-ikan-label" for="nama_ikan">
                            2. Nama ikan
                        </label>

                        <input
                            type="text"
                            name="nama_ikan"
                            id="nama_ikan"
                            class="form-ikan-input"
                            placeholder="Contoh: Tuna Sirip Kuning"
                            value="{{ old('nama_ikan', $ikan->nama_ikan ?? '') }}"
                            maxlength="100"
                            required
                        >
                    </div>

                    {{-- 3. Jenis ikan --}}
                    <div class="form-ikan-field">
                        <label class="form-ikan-label" for="jenis_ikan">
                            3. Jenis ikan
                        </label>

                        <input
                            type="text"
                            name="jenis_ikan"
                            id="jenis_ikan"
                            class="form-ikan-input"
                            placeholder="Contoh: Ikan laut"
                            value="{{ old('jenis_ikan', $ikan->jenis_ikan ?? '') }}"
                            maxlength="100"
                            required
                        >
                    </div>

                    {{-- 4. Harga --}}
                    <div class="form-ikan-field">
                        <label class="form-ikan-label" for="harga_per_kg">
                            4. Harga per kg
                        </label>

                        <input
                            type="number"
                            name="harga_per_kg"
                            id="harga_per_kg"
                            class="form-ikan-input"
                            placeholder="Contoh: Rp 92.000"
                            value="{{ old('harga_per_kg', $ikan->harga_per_kg ?? '') }}"
                            min="0.01"
                            step="0.01"
                            required
                        >
                    </div>

                    {{-- 5. Stok --}}
                    <div class="form-ikan-field">
                        <label class="form-ikan-label" for="stok">
                            5. Stok (kg)
                        </label>

                        <div class="form-ikan-stok-wrapper">
                            <input
                                type="number"
                                name="stok"
                                id="stok"
                                class="form-ikan-input"
                                placeholder="Contoh: 60"
                                value="{{ old('stok', $ikan->stok ?? '') }}"
                                min="0"
                                step="0.5"
                                required
                            >

                            <span class="form-ikan-stok-unit">kg</span>
                        </div>
                    </div>

                </div>

                {{-- KOLOM KANAN --}}
                <div>

                    {{-- 6. Deskripsi --}}
                    <div class="form-ikan-field">
                        <label class="form-ikan-label" for="deskripsi">
                            6. Deskripsi
                        </label>

                        <textarea
                            name="deskripsi"
                            id="deskripsi"
                            class="form-ikan-textarea"
                            placeholder="Ceritakan kondisi dan asal ikan"
                        >{{ old('deskripsi', $ikan->deskripsi ?? '') }}</textarea>
                    </div>

                    {{-- 7. Foto ikan --}}
                    <div class="form-ikan-field">
                        <label class="form-ikan-label">
                            7. Foto ikan
                        </label>

                        <label for="foto-ikan" class="form-ikan-upload" id="drop-area">

                            @if (isset($ikan) && $ikan->foto)
                                <img
                                    src="{{ asset('storage/' . $ikan->foto) }}"
                                    id="preview-foto"
                                    class="form-ikan-preview"
                                    alt="Foto ikan"
                                >
                            @else
                                <img
                                    src=""
                                    id="preview-foto"
                                    class="form-ikan-preview"
                                    alt="Pratinjau foto"
                                    style="display:none"
                                >
                            @endif

                            <div class="form-ikan-upload-icon" id="upload-icon">
                                +
                            </div>

                            <strong id="upload-title">
                                Seret foto ke sini
                            </strong>

                            <small id="upload-description">
                                JPG atau PNG, maksimal 2 MB
                            </small>

                            <span class="form-ikan-upload-button">
                                Pilih Berkas
                            </span>

                            <input
                                type="file"
                                name="foto"
                                id="foto-ikan"
                                accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                                hidden
                            >
                        </label>
                    </div>

                    {{-- Informasi lokasi --}}
                    <div class="form-ikan-info">
                        <i class="bi bi-info-circle-fill"></i>
                        <span>
                            Lokasi titik kumpul diambil dari akun Anda
                        </span>
                    </div>

                </div>

            </div>

            {{-- Tombol --}}
            <div class="form-ikan-actions">
                <a
                    href="{{ route('pengelola.ikan.index') }}"
                    class="form-ikan-cancel"
                >
                    Batal
                </a>

                <button type="submit" class="form-ikan-save">
                    Simpan
                </button>
            </div>

        </div>
    </form>

</div>

<script>
    const inputFoto = document.getElementById('foto-ikan');
    const dropArea = document.getElementById('drop-area');
    const previewFoto = document.getElementById('preview-foto');
    const uploadTitle = document.getElementById('upload-title');
    const uploadDescription = document.getElementById('upload-description');
    const uploadIcon = document.getElementById('upload-icon');

    function tampilkanFoto(file) {
        if (!file) return;

        const tipeValid = ['image/jpeg', 'image/png'];

        if (!tipeValid.includes(file.type)) {
            alert('Foto harus berformat JPG atau PNG.');
            inputFoto.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            inputFoto.value = '';
            return;
        }

        previewFoto.src = URL.createObjectURL(file);
        previewFoto.style.display = 'block';

        uploadIcon.style.display = 'none';
        uploadTitle.textContent = file.name;
        uploadDescription.textContent = 'Foto berhasil dipilih';
    }

    inputFoto.addEventListener('change', function () {
        tampilkanFoto(this.files[0]);
    });

    dropArea.addEventListener('dragover', function (e) {
        e.preventDefault();
        dropArea.classList.add('dragover');
    });

    dropArea.addEventListener('dragleave', function () {
        dropArea.classList.remove('dragover');
    });

    dropArea.addEventListener('drop', function (e) {
        e.preventDefault();
        dropArea.classList.remove('dragover');

        const file = e.dataTransfer.files[0];

        if (!file) return;

        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        inputFoto.files = dataTransfer.files;

        tampilkanFoto(file);
    });
</script>
@endsection
