@extends('roles.layout') @section('title', 'Dashboard Admin') @section('content')<h3>Dashboard Admin</h3>
<div class="row g-3 mt-2">
    <div class="col-md-4">
        <div class="card card-body"><small>Pengguna Aktif</small>
            <h2>{{ $penggunaAktif }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-body"><small>Total Transaksi</small>
            <h2>{{ $totalTransaksi }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-body"><small>Pengelola Menunggu Persetujuan</small>
            <h2>{{ $menunggu }}</h2>
        </div>
    </div>
</div><a class="btn btn-primary mt-3" href="{{ route('admin.pengguna.index') }}">Kelola akun pengguna</a>@endsection
