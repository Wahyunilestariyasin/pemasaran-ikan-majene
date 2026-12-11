@extends('roles.layout') @section('title', 'Profil Saya') @section('content')<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <h3 class="mb-3">Profil Saya</h3>
                <form method="POST" action="{{ route('profile.update') }}">@csrf @method('PUT')
                    <div class="mb-3"><label class="form-label">Nama</label><input name="nama" class="form-control"
                            value="{{ old('nama', auth()->user()->nama) }}" required></div>
                    <div class="mb-3"><label class="form-label">Email</label><input class="form-control"
                            value="{{ auth()->user()->email }}" disabled><small class="text-muted">Email tidak dapat
                            diubah dari halaman ini.</small></div>
                    <div class="mb-3"><label class="form-label">Nomor WhatsApp</label><input name="no_whatsapp"
                            class="form-control" value="{{ old('no_whatsapp', auth()->user()->no_whatsapp) }}" required>
                    </div>
                    @if (auth()->user()->role === 'pengelola')
                        <div class="mb-3"><label class="form-label">Nama Titik Kumpul</label><input
                                name="nama_titik_kumpul" class="form-control"
                                value="{{ old('nama_titik_kumpul', auth()->user()->nama_titik_kumpul) }}" required></div>
                        <div class="mb-3"><label class="form-label">Lokasi</label>
                            <textarea name="lokasi" class="form-control" required>{{ old('lokasi', auth()->user()->lokasi) }}</textarea>
                        </div>
                    @endif
                    <hr>
                    <h5>Ganti Kata Sandi (opsional)</h5>
                    <div class="mb-3"><label class="form-label">Kata Sandi Saat Ini</label><input type="password"
                            name="password_lama" class="form-control" autocomplete="current-password"></div>
                    <div class="mb-3"><label class="form-label">Kata Sandi Baru</label><input type="password"
                            name="password" class="form-control" autocomplete="new-password"></div>
                    <div class="mb-3"><label class="form-label">Konfirmasi Kata Sandi Baru</label><input
                            type="password" name="password_confirmation" class="form-control"
                            autocomplete="new-password"></div><button class="btn btn-primary">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>@endsection
