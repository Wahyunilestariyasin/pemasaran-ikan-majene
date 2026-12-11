@extends('roles.layout') @section('title', 'Detail Pengguna') @section('content')<h3>
    Detail Pengguna</h3>
<div class="card">
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-3">Nama</dt>
            <dd class="col-sm-9">{{ $pengguna->nama }}</dd>
            <dt class="col-sm-3">Username</dt>
            <dd class="col-sm-9">{{ $pengguna->username }}</dd>
            <dt class="col-sm-3">Email</dt>
            <dd class="col-sm-9">{{ $pengguna->email }}</dd>
            <dt class="col-sm-3">Nomor WhatsApp</dt>
            <dd class="col-sm-9">{{ $pengguna->no_whatsapp ?? '-' }}</dd>
            <dt class="col-sm-3">Role</dt>
            <dd class="col-sm-9">{{ ucfirst($pengguna->role) }}</dd>
            <dt class="col-sm-3">Status</dt>
            <dd class="col-sm-9">{{ str_replace('_', ' ', ucfirst($pengguna->status_akun)) }}</dd>
            @if ($pengguna->role === 'pengelola')
                <dt class="col-sm-3">Titik Kumpul</dt>
                <dd class="col-sm-9">{{ $pengguna->nama_titik_kumpul ?? '-' }}</dd>
                <dt class="col-sm-3">Lokasi</dt>
                <dd class="col-sm-9">{{ $pengguna->lokasi ?? '-' }}</dd>
            @endif
        </dl><a href="{{ route('admin.pengguna.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>@endsection
