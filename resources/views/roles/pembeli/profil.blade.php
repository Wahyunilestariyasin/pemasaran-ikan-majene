@extends('roles.layout')
@section('title', 'Profil Saya')
@section('body_class', 'page-profil-pembeli')

@section('content')
@php
    $user = auth()->user();
    $inisial = mb_strtoupper(mb_substr($user->nama, 0, 1));
@endphp

<div class="pf-wrap">

    <div class="pf-head">
        <h1>Profil saya</h1>
        <p>Kelola informasi akun dan keamanan kata sandi Anda.</p>
    </div>

    <div class="pf-grid">

        {{-- RINGKASAN AKUN --}}
        <aside class="pf-ringkas">
            <div class="pf-avatar">{{ $inisial }}</div>
            <h2>{{ $user->nama }}</h2>
            <span class="pf-role">Pembeli</span>

            <dl>
                <dt>Email</dt>
                <dd>{{ $user->email }}</dd>
                <dt>Nomor WhatsApp</dt>
                <dd>{{ $user->no_whatsapp ?: 'Belum diisi' }}</dd>
            </dl>

            <a href="{{ route('pembeli.pesanan.index') }}" class="pf-tautan">Lihat pesanan saya</a>
        </aside>

        <div class="pf-kolom">

            {{-- INFORMASI AKUN --}}
            <section class="pf-card">
                <h3>Informasi akun</h3>

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="pf-field">
                        <label for="nama">Nama</label>
                        <input type="text" id="nama" name="nama" value="{{ old('nama', $user->nama) }}"
                               required maxlength="100" class="@error('nama') salah @enderror">
                        @error('nama')<small class="pf-error">{{ $message }}</small>@enderror
                    </div>

                    <div class="pf-field">
                        <label for="email">Email</label>
                        <input type="email" id="email" value="{{ $user->email }}" disabled>
                        <small>Email tidak dapat diubah dari halaman ini.</small>
                    </div>

                    <div class="pf-field">
                        <label for="no_whatsapp">Nomor WhatsApp</label>
                        <input type="text" id="no_whatsapp" name="no_whatsapp"
                               value="{{ old('no_whatsapp', $user->no_whatsapp) }}"
                               required maxlength="20" inputmode="tel" class="@error('no_whatsapp') salah @enderror">
                        @error('no_whatsapp')<small class="pf-error">{{ $message }}</small>@enderror
                        <small>Dipakai Pengelola untuk menghubungi Anda setelah pesanan dikonfirmasi.</small>
                    </div>

                    <div class="pf-aksi">
                        <button type="submit">Simpan profil</button>
                    </div>
                </form>
            </section>

            {{-- GANTI KATA SANDI --}}
            <section class="pf-card">
                <h3>Ganti kata sandi</h3>
                <p class="pf-sub">Kosongkan bagian ini jika tidak ingin mengganti kata sandi.</p>

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    {{-- Nilai ini tetap dikirim agar validasi profil terpenuhi --}}
                    <input type="hidden" name="nama" value="{{ $user->nama }}">
                    <input type="hidden" name="no_whatsapp" value="{{ $user->no_whatsapp }}">

                    <div class="pf-field">
                        <label for="password_lama">Kata sandi saat ini</label>
                        <input type="password" id="password_lama" name="password_lama" autocomplete="current-password"
                               class="@error('password_lama') salah @enderror">
                        @error('password_lama')<small class="pf-error">{{ $message }}</small>@enderror
                    </div>

                    <div class="pf-field">
                        <label for="password">Kata sandi baru</label>
                        <input type="password" id="password" name="password" autocomplete="new-password"
                               class="@error('password') salah @enderror">
                        @error('password')<small class="pf-error">{{ $message }}</small>@enderror
                        <small>Minimal 8 karakter.</small>
                    </div>

                    <div class="pf-field">
                        <label for="password_confirmation">Konfirmasi kata sandi baru</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password">
                    </div>

                    <div class="pf-aksi">
                        <button type="submit">Ganti kata sandi</button>
                    </div>
                </form>
            </section>

        </div>
    </div>
</div>
@endsection