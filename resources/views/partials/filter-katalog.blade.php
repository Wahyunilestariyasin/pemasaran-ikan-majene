{{-- Form pencarian & filter katalog. Variabel: $action (URL tujuan), $jenisIkan --}}
<form action="{{ $action }}" method="GET" class="card card-body mb-4">
    <div class="row g-2">
        <div class="col-md-4"><input type="text" name="cari" class="form-control"
                placeholder="Cari nama atau jenis ikan..." value="{{ request('cari') }}"></div>
        <div class="col-md-2"><select name="jenis" class="form-select">
                <option value="">Semua jenis</option>
                @foreach ($jenisIkan ?? [] as $jenis)
                    <option value="{{ $jenis }}" @selected(request('jenis') === $jenis)>{{ $jenis }}</option>
                @endforeach
            </select></div>
        <div class="col-md-2"><input type="number" name="harga_min" min="0" class="form-control"
                placeholder="Harga min." value="{{ request('harga_min') }}"></div>
        <div class="col-md-2"><input type="number" name="harga_max" min="0" class="form-control"
                placeholder="Harga maks." value="{{ request('harga_max') }}"></div>
        <div class="col-md-2"><select name="urut" class="form-select">
                <option value="">Terbaru</option>
                <option value="termurah" @selected(request('urut') === 'termurah')>Termurah</option>
                <option value="termahal" @selected(request('urut') === 'termahal')>Termahal</option>
            </select></div>
        <div class="col-md-10"><input name="titik_kumpul" class="form-control" placeholder="Nama titik kumpul"
                value="{{ request('titik_kumpul') }}"></div>
        <div class="col-md-2"><button type="submit" class="btn btn-login w-100"><i class="bi bi-search"></i> Cari /
                Filter</button></div>
    </div>
</form>
