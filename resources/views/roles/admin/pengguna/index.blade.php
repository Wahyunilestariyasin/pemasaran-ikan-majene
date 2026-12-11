@extends('roles.layout')
@section('title', 'Kelola Pengguna')
@section('content')
    <h3>
        Kelola Pengguna</h3>
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4"><input class="form-control" name="cari" placeholder="Cari nama, username, email"
                value="{{ request('cari') }}"></div>
        <div class="col-md-3"><select class="form-select" name="role">
                <option value="">Semua role</option>
                @foreach (['admin', 'pengelola', 'pembeli'] as $r)
                    <option value="{{ $r }}" @selected(request('role') === $r)>{{ ucfirst($r) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3"><select class="form-select" name="status">
                <option value="">Semua status</option>
                @foreach (['menunggu_persetujuan', 'aktif', 'nonaktif', 'ditolak'] as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ str_replace('_', ' ', ucfirst($st)) }}
                    </option>
                @endforeach
            </select></div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Filter</button></div>
    </form>
    <div class="table-responsive">
        <table class="table table-hover bg-white">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penggunas as $u)
                    <tr>
                        <td>{{ $u->nama }}</td>
                        <td>{{ $u->email }}</td>
                        <td>{{ ucfirst($u->role) }}</td>
                        <td><span
                                class="badge text-bg-{{ $u->status_akun === 'aktif' ? 'success' : ($u->status_akun === 'ditolak' ? 'danger' : ($u->status_akun === 'nonaktif' ? 'secondary' : 'warning')) }}">{{ str_replace('_', ' ', ucfirst($u->status_akun)) }}</span>
                        </td>
                        <td class="d-flex flex-wrap gap-1">
                            <a class="btn btn-sm btn-outline-primary"
                                href="{{ route('admin.pengguna.show', $u) }}">Detail</a>
                            @if ($u->role === 'pengelola' && $u->status_akun === 'menunggu_persetujuan')
                                <form method="POST" action="{{ route('admin.pengguna.approve', $u) }}">@csrf
                                    @method('PATCH')<button class="btn btn-sm btn-success">Setujui</button></form>
                                <form method="POST" action="{{ route('admin.pengguna.reject', $u) }}"
                                    onsubmit="return confirm('Tolak pendaftaran ini?')">@csrf @method('PATCH')<button
                                        class="btn btn-sm btn-danger">Tolak</button></form>
                            @elseif(in_array($u->status_akun, ['aktif', 'nonaktif']) && $u->id_pengguna !== auth()->id())
                                <form method="POST" action="{{ route('admin.pengguna.toggle', $u) }}">@csrf
                                    @method('PATCH')<button
                                        class="btn btn-sm btn-outline-secondary">{{ $u->status_akun === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </form>
                            @endif
                            @if ($u->id_pengguna !== auth()->id())
                                <form method="POST" action="{{ route('admin.pengguna.destroy', $u) }}"
                                    onsubmit="return confirm('Hapus pengguna ini? Data yang masih memiliki relasi tidak dapat dihapus.')">
                                    @csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Pengguna tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $penggunas->links() }}
@endsection
