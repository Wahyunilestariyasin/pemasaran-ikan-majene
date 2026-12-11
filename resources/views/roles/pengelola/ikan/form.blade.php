@extends('roles.layout') @section('title', isset($ikan) ? 'Edit Ikan' : 'Tambah Ikan') @section('content')<h3>
    {{ isset($ikan) ? 'Edit Data Ikan' : 'Tambah Data Ikan' }}</h3>
<form method="POST" enctype="multipart/form-data"
    action="{{ isset($ikan) ? route('pengelola.ikan.update', $ikan) : route('pengelola.ikan.store') }}">@csrf @if (isset($ikan))
        @method('PUT')
    @endif
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Nama ikan</label><input class="form-control" name="nama_ikan"
                value="{{ old('nama_ikan', $ikan->nama_ikan ?? '') }}" required></div>
        <div class="col-md-6"><label class="form-label">Jenis ikan</label><input class="form-control" name="jenis_ikan"
                value="{{ old('jenis_ikan', $ikan->jenis_ikan ?? '') }}" required></div>
        <div class="col-md-6"><label class="form-label">Nelayan penyedia</label><select class="form-select"
                name="id_nelayan" required {{ $nelayans->isEmpty() ? 'disabled' : '' }}>
                <option value="">Pilih nelayan</option>
                @foreach ($nelayans as $n)
                    <option value="{{ $n->id_nelayan }}" @selected(old('id_nelayan', $ikan->id_nelayan ?? '') == $n->id_nelayan)>{{ $n->nama_nelayan }}</option>
                @endforeach
            </select>
            @if ($nelayans->isEmpty())
                <small class="text-danger">Belum ada data nelayan. Tambahkan nelayan terlebih dahulu pada menu Data
                    Nelayan.</small>
            @endif
        </div>
        <div class="col-md-6"><label class="form-label">Harga per kg</label><input type="number" min="0.01"
                step="0.01" class="form-control" name="harga_per_kg"
                value="{{ old('harga_per_kg', $ikan->harga_per_kg ?? '') }}" required></div>
        <div class="col-md-6"><label class="form-label">Stok (kg)</label><input type="number" min="0"
                step="0.5" class="form-control" name="stok" value="{{ old('stok', $ikan->stok ?? 0) }}" required>
        </div>
        <div class="col-md-6"><label class="form-label">Foto JPG/PNG (maks. 2 MB)</label><input type="file"
                accept=".jpg,.jpeg,.png" class="form-control" name="foto" id="foto-ikan">
            @if (isset($ikan) && $ikan->foto)
                <img id="preview-foto" src="{{ asset('storage/' . $ikan->foto) }}" alt="Foto ikan"
                class="img-thumbnail mt-2" style="max-height:160px">@else<img id="preview-foto" alt="Pratinjau foto"
                    class="img-thumbnail mt-2 d-none" style="max-height:160px">
            @endif
        </div>
        <div class="col-12"><label class="form-label">Deskripsi</label>
            <textarea class="form-control" name="deskripsi">{{ old('deskripsi', $ikan->deskripsi ?? '') }}</textarea>
        </div>
    </div><button class="btn btn-primary mt-3">Simpan</button>
</form>
<script>
    document.getElementById('foto-ikan')?.addEventListener('change', function(e) {
        const f = e.target.files[0],
            img = document.getElementById('preview-foto');
        if (f) {
            img.src = URL.createObjectURL(f);
            img.classList.remove('d-none');
        }
    });
</script>@endsection
