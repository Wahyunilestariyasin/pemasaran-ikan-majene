
@extends('roles.layout')

@section('title', 'Profil Saya')

@section('content')

@php
    $user = auth()->user();
    $role = $user->role;
@endphp

<div class="container-fluid px-0">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Profil Saya</h3>
        <p class="text-muted mb-0">
            Kelola informasi akun dan keamanan kata sandi Anda.
        </p>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-9">

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">

                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width:60px;height:60px;background:#e0f2ed;color:#08765f;font-size:22px;font-weight:700;">
                            {{ strtoupper(substr($user->nama, 0, 1)) }}
                        </div>

                        <div>
                            <h5 class="fw-bold mb-1">{{ $user->nama }}</h5>
                            <span class="badge text-bg-light">
                                {{ ucfirst($role) }}
                            </span>
                        </div>
                    </div>

                    <hr>

                    <h5 class="fw-bold mb-3">Informasi Akun</h5>

                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama</label>
                            <input
                                type="text"
                                name="nama"
                                class="form-control"
                                value="{{ old('nama', $user->nama) }}"
                                required
                                maxlength="100"
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input
                                type="email"
                                class="form-control bg-light"
                                value="{{ $user->email }}"
                                disabled
                            >
                            <small class="text-muted">
                                Email tidak dapat diubah dari halaman ini.
                            </small>
                        </div>

                        @if(in_array($role, ['pembeli', 'pengelola']))

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Nomor WhatsApp
                                </label>

                                <input
                                    type="text"
                                    name="no_whatsapp"
                                    class="form-control"
                                    value="{{ old('no_whatsapp', $user->no_whatsapp) }}"
                                    required
                                    maxlength="20"
                                >
                            </div>

                        @endif

                        @if($role === 'pengelola')

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Nama Titik Kumpul
                                </label>

                                <input
                                    type="text"
                                    name="nama_titik_kumpul"
                                    class="form-control"
                                    value="{{ old('nama_titik_kumpul', $user->nama_titik_kumpul) }}"
                                    required
                                    maxlength="150"
                                >
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Lokasi
                                </label>

                                <textarea
                                    name="lokasi"
                                    class="form-control"
                                    rows="3"
                                    required
                                    maxlength="500"
                                >{{ old('lokasi', $user->lokasi) }}</textarea>
                            </div>

                        @endif

                        <div class="d-flex justify-content-end">
                            <button
                                type="submit"
                                class="btn text-white px-4"
                                style="background:#315b80;"
                            >
                                <i class="bi bi-save me-1"></i>
                                Simpan Profil
                            </button>
                        </div>

                    </form>

                </div>
            </div>

            {{-- Ganti Kata Sandi --}}
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <div class="mb-3">
                        <h5 class="fw-bold mb-1">
                            <i class="bi bi-shield-lock me-2"></i>
                            Ganti Kata Sandi
                        </h5>

                        <p class="text-muted small mb-0">
                            Kosongkan bagian ini jika tidak ingin mengganti kata sandi.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PUT')

                        {{-- Nilai nama tetap dikirim agar validasi profil terpenuhi --}}
                        <input type="hidden" name="nama" value="{{ $user->nama }}">

                        @if(in_array($role, ['pembeli', 'pengelola']))
                            <input type="hidden" name="no_whatsapp" value="{{ $user->no_whatsapp }}">
                        @endif

                        @if($role === 'pengelola')
                            <input type="hidden" name="nama_titik_kumpul" value="{{ $user->nama_titik_kumpul }}">
                            <input type="hidden" name="lokasi" value="{{ $user->lokasi }}">
                        @endif

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Kata Sandi Saat Ini
                            </label>

                            <input
                                type="password"
                                name="password_lama"
                                class="form-control"
                                autocomplete="current-password"
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Kata Sandi Baru
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                autocomplete="new-password"
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Konfirmasi Kata Sandi Baru
                            </label>

                            <input
                                type="password"
                                name="password_confirmation"
                                class="form-control"
                                autocomplete="new-password"
                            >
                        </div>

                        <div class="d-flex justify-content-end">
                            <button
                                type="submit"
                                class="btn text-white px-4"
                                style="background:#315b80;"
                            >
                                <i class="bi bi-key me-1"></i>
                                Ganti Kata Sandi
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection
