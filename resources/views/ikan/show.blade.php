@extends(auth()->check() ? 'roles.layout' : 'layouts.guest')
@section('title', $ikan->nama_ikan)
@section('content')
    <div @guest class="container py-4" @endguest>
        <a class="btn btn-outline-secondary btn-sm mb-3" href="{{ $kembali }}"><i class="bi bi-arrow-left"></i>
            {{ auth()->check() && auth()->user()->role === 'pembeli' ? 'Kembali ke katalog' : (auth()->check() ? 'Kembali ke dashboard' : 'Kembali ke katalog') }}</a>
        <div class="row g-4">
            <div class="col-md-5">
                @if ($ikan->foto)
                <img class="img-fluid rounded" src="{{ asset('storage/' . $ikan->foto) }}" alt="{{ $ikan->nama_ikan }}">@else
                    <div
                        class="bg-secondary-subtle rounded d-flex align-items-center justify-content-center foto-placeholder">
                        Foto belum tersedia</div>
                @endif
            </div>
            <div class="col-md-7">
                <h2>{{ $ikan->nama_ikan }}</h2>
                <p class="text-muted">{{ $ikan->jenis_ikan }}</p>
                <h4 class="text-primary">Rp {{ number_format($ikan->harga_per_kg, 0, ',', '.') }} / kg</h4>
                <p>Stok: <strong>{{ number_format((float) $ikan->stok, 2, ',', '.') }} kg</strong></p>
                <p>{{ $ikan->deskripsi }}</p>
                <hr>
                <p><b>Nelayan:</b> {{ $ikan->nelayan?->nama_nelayan ?? '-' }}</p>
                <p><b>Titik kumpul:</b> {{ $ikan->pengelola?->nama_titik_kumpul ?? '-' }}</p>
                <p><b>Lokasi:</b> {{ $ikan->pengelola?->lokasi ?? '-' }}</p>
                @if ((float) $ikan->stok < 0.5)
                    <div class="alert alert-warning">Stok ikan habis atau tidak mencukupi untuk pesanan minimum.</div>
                @else
                    @auth @if (auth()->user()->role === 'pembeli')
                        <form method="POST" action="{{ route('pembeli.pesanan.store') }}" class="card card-body">
                            @csrf<input type="hidden" name="id_ikan" value="{{ $ikan->id_ikan }}"><label
                                class="form-label" for="jumlah_kg">Jumlah (kg), minimal 0,5 dan kelipatan 0,5</label><input
                                id="jumlah_kg" type="number" name="jumlah_kg"
                                class="form-control @error('jumlah_kg') is-invalid @enderror" min="0.5"
                                max="{{ $ikan->stok }}" step="0.5" value="{{ old('jumlah_kg', 0.5) }}" required>
                            @error('jumlah_kg')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <p class="small text-muted mt-2">Perkiraan total: <strong id="perkiraan-total">Rp 0</strong></p>
                            <button class="btn btn-primary">Buat Pesanan</button>
                        </form>
                    @elseif(auth()->user()->role === 'pengelola')
                        <p class="text-muted">Login sebagai Pembeli untuk memesan ikan.</p>
                @endif @else<a class="btn btn-primary" href="{{ route('login') }}">Login untuk
                    memesan</a>@endauth
            @endif
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
    const jumlah = document.getElementById('jumlah_kg');
    if (jumlah) {
        const harga = {{ (float) $ikan->harga_per_kg }};
        const total = document.getElementById('perkiraan-total');
        const format = n => 'Rp ' + new Intl.NumberFormat('id-ID').format(n);

        function hitung() {
            total.textContent = format((parseFloat(jumlah.value) || 0) * harga)
        }
        jumlah.addEventListener('input', hitung);
        hitung();
    }
    setInterval(() => {
        if (!document.hidden && !document.activeElement?.matches('input,select,textarea')) window.location
            .reload();
    }, 30000);
</script>
@endpush
