
@extends('roles.layout')

@section('title', 'Kelola Pengguna')

@section('content')

<div class="user-management">

    {{-- JUDUL HALAMAN --}}
    <div class="user-page-heading">
        <div>
            <h2>Kelola Pengguna</h2>
            <p>Kelola akun pembeli, pengelola, dan administrator Ikan Majene.</p>
        </div>

        <div class="user-total">
            <i class="bi bi-people-fill"></i>
            {{ number_format($jumlahSemua, 0, ',', '.') }} akun terdaftar
        </div>
    </div>


    {{-- TAB FILTER PERAN --}}
    <div class="user-tabs">

        <a href="{{ route('admin.pengguna.index', request()->except(['page', 'role', 'pilih'])) }}"
           class="{{ !request('role') ? 'active' : '' }}">
            Semua
            <span>{{ $jumlahSemua }}</span>
        </a>

        <a href="{{ route('admin.pengguna.index', array_merge(request()->except(['page', 'role', 'pilih']), ['role' => 'pembeli'])) }}"
           class="{{ request('role') === 'pembeli' ? 'active' : '' }}">
            Pembeli
            <span>{{ $jumlahPembeli }}</span>
        </a>

        <a href="{{ route('admin.pengguna.index', array_merge(request()->except(['page', 'role', 'pilih']), ['role' => 'pengelola'])) }}"
           class="{{ request('role') === 'pengelola' ? 'active' : '' }}">
            Pengelola
            <span>{{ $jumlahPengelola }}</span>
        </a>

        <a href="{{ route('admin.pengguna.index', array_merge(request()->except(['page', 'role', 'pilih']), ['role' => 'admin'])) }}"
           class="{{ request('role') === 'admin' ? 'active' : '' }}">
            Admin
            <span>{{ $jumlahAdmin }}</span>
        </a>

        <a href="{{ route('admin.pengguna.index', array_merge(request()->except(['page', 'role', 'pilih']), ['role' => 'menunggu'])) }}"
           class="{{ request('role') === 'menunggu' ? 'active' : '' }}">
            Menunggu Persetujuan
            <span class="waiting-count">{{ $jumlahMenunggu }}</span>
        </a>

    </div>


    {{-- FILTER PENCARIAN --}}
    <div class="user-filter-panel">

        <form action="{{ route('admin.pengguna.index') }}" method="GET">

            @if(request('role'))
                <input type="hidden" name="role" value="{{ request('role') }}">
            @endif

            <div class="user-search-box">
                <i class="bi bi-search"></i>

                <input
                    type="search"
                    name="cari"
                    value="{{ request('cari') }}"
                    placeholder="Cari nama, username, atau email pengguna..."
                >
            </div>

            <select name="status" class="user-status-select">
                <option value="">Semua Status Akun</option>

                <option value="aktif" @selected(request('status') === 'aktif')>
                    Aktif
                </option>

                <option value="nonaktif" @selected(request('status') === 'nonaktif')>
                    Nonaktif
                </option>

                <option value="menunggu_persetujuan" @selected(request('status') === 'menunggu_persetujuan')>
                    Menunggu Persetujuan
                </option>

                <option value="ditolak" @selected(request('status') === 'ditolak')>
                    Ditolak
                </option>
            </select>

            <button type="submit" class="user-filter-button">
                <i class="bi bi-funnel"></i>
                Filter
            </button>

            <a href="{{ route('admin.pengguna.index', request('role') ? ['role' => request('role')] : []) }}"
               class="user-reset-button">
                Reset
            </a>

        </form>

    </div>


    {{-- TABEL DAN DETAIL PENGGUNA --}}
    <div class="user-content-grid">

        {{-- DAFTAR PENGGUNA --}}
        <div class="user-table-card">

            <div class="user-table-heading">
                <div>
                    <h4>Daftar Pengguna</h4>
                    <p>Informasi akun yang terdaftar di sistem.</p>
                </div>

                <span>{{ $penggunas->total() }} pengguna</span>
            </div>


            <div class="table-responsive">

                <table class="table user-table align-middle">

                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Username / Email</th>
                            <th>Peran</th>
                            <th>Status Akun</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($penggunas as $u)

                            @php
                                $statusLabel = [
                                    'aktif' => 'Aktif',
                                    'nonaktif' => 'Nonaktif',
                                    'menunggu_persetujuan' => 'Menunggu Persetujuan',
                                    'ditolak' => 'Ditolak'
                                ][$u->status_akun] ?? ucfirst($u->status_akun);

                                $statusClass = [
                                    'aktif' => 'status-active',
                                    'nonaktif' => 'status-inactive',
                                    'menunggu_persetujuan' => 'status-waiting',
                                    'ditolak' => 'status-rejected'
                                ][$u->status_akun] ?? 'status-inactive';

                                $isSelected = $selectedPengguna &&
                                    (int) $selectedPengguna->id_pengguna === (int) $u->id_pengguna;

                                $selectUrl = route(
                                    'admin.pengguna.index',
                                    array_merge(request()->query(), [
                                        'pilih' => $u->id_pengguna
                                    ])
                                );
                            @endphp

                            <tr class="{{ $isSelected ? 'selected-row' : '' }}">

                                <td>
                                    <a href="{{ $selectUrl }}" class="user-name-link">
                                        <span class="user-row-avatar">
                                            {{ strtoupper(substr($u->nama, 0, 1)) }}
                                        </span>

                                        <strong>{{ $u->nama }}</strong>
                                    </a>
                                </td>

                                <td>
                                    <div class="user-email">
                                        {{ '@' . $u->username }}
                                    </div>

                                    <small class="user-email-small">
                                        {{ $u->email }}
                                    </small>
                                </td>

                                <td>
                                    <span class="user-role-label">
                                        {{ ucfirst($u->role) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="user-status {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                <td>
                                    <div class="user-action-list">

                                        @if($u->role === 'pengelola' && $u->status_akun === 'menunggu_persetujuan')

                                            <form method="POST"
                                                  action="{{ route('admin.pengguna.approve', $u) }}">
                                                @csrf
                                                @method('PATCH')

                                                <button class="action-approve" type="submit">
                                                    Setujui
                                                </button>
                                            </form>

                                            <form method="POST"
                                                  action="{{ route('admin.pengguna.reject', $u) }}"
                                                  onsubmit="return confirm('Tolak pendaftaran pengelola ini?')">
                                                @csrf
                                                @method('PATCH')

                                                <button class="action-reject" type="submit">
                                                    Tolak
                                                </button>
                                            </form>

                                        @elseif(in_array($u->status_akun, ['aktif', 'nonaktif']) && (int) $u->id_pengguna !== (int) auth()->id())

                                            <form method="POST"
                                                  action="{{ route('admin.pengguna.toggle', $u) }}">
                                                @csrf
                                                @method('PATCH')

                                                <button class="action-toggle" type="submit">
                                                    {{ $u->status_akun === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>

                                        @endif

                                        <a href="{{ route('admin.pengguna.show', $u) }}"
                                           class="action-detail">
                                            Detail
                                        </a>

                                        @if((int) $u->id_pengguna !== (int) auth()->id())

                                            <form method="POST"
                                                  action="{{ route('admin.pengguna.destroy', $u) }}"
                                                  onsubmit="return confirm('Hapus akun {{ addslashes($u->nama) }}? Tindakan ini tidak dapat dibatalkan.')">
                                                @csrf
                                                @method('DELETE')

                                                <button class="action-delete" type="submit">
                                                    Hapus
                                                </button>
                                            </form>

                                        @endif

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5">
                                    <div class="user-empty">
                                        <i class="bi bi-person-x"></i>
                                        <strong>Pengguna tidak ditemukan</strong>
                                        <span>Coba ubah kata kunci atau filter pencarian.</span>
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}
            @if($penggunas->hasPages())

                <div class="user-pagination">

                    <small>
                        Menampilkan
                        {{ $penggunas->firstItem() }}–{{ $penggunas->lastItem() }}
                        dari {{ $penggunas->total() }} pengguna
                    </small>

                    {{ $penggunas->links() }}

                </div>

            @endif

        </div>


        {{-- PANEL DETAIL AKUN --}}
        <aside class="user-detail-panel">

            @if($selectedPengguna)

                @php
                    $detailStatus = [
                        'aktif' => 'Aktif',
                        'nonaktif' => 'Nonaktif',
                        'menunggu_persetujuan' => 'Menunggu Persetujuan',
                        'ditolak' => 'Ditolak'
                    ][$selectedPengguna->status_akun] ?? ucfirst($selectedPengguna->status_akun);
                @endphp

                <div class="detail-panel-heading">
                    <h4>Detail Akun</h4>
                    <span>Informasi pengguna terpilih</span>
                </div>

                <div class="detail-user-header">

                    <div class="detail-user-avatar">
                        {{ strtoupper(substr($selectedPengguna->nama, 0, 2)) }}
                    </div>

                    <div>
                        <h5>{{ $selectedPengguna->nama }}</h5>
                        <span>{{ ucfirst($selectedPengguna->role) }}</span>
                    </div>

                </div>


                <div class="detail-information">

                    <div class="detail-information-item">
                        <small>Username</small>
                        <strong>{{ '@' . $selectedPengguna->username }}</strong>
                    </div>

                    <div class="detail-information-item">
                        <small>Email</small>
                        <strong>{{ $selectedPengguna->email }}</strong>
                    </div>

                    <div class="detail-information-item">
                        <small>Status Akun</small>
                        <strong>{{ $detailStatus }}</strong>
                    </div>

                    <div class="detail-information-item">
                        <small>Nomor WhatsApp</small>
                        <strong>{{ $selectedPengguna->no_whatsapp ?: '-' }}</strong>
                    </div>

                    @if($selectedPengguna->role === 'pengelola')

                        <div class="detail-information-item">
                            <small>Nama Titik Kumpul</small>
                            <strong>{{ $selectedPengguna->nama_titik_kumpul ?: '-' }}</strong>
                        </div>

                        <div class="detail-information-item">
                            <small>Lokasi</small>
                            <strong>{{ $selectedPengguna->lokasi ?: '-' }}</strong>
                        </div>

                    @endif

                    <div class="detail-information-item">
                        <small>Bergabung</small>
                        <strong>
                            {{ $selectedPengguna->created_at?->translatedFormat('d F Y') ?? '-' }}
                        </strong>
                    </div>

                    <div class="detail-information-item">
                        <small>ID Pengguna</small>
                        <strong>#{{ $selectedPengguna->id_pengguna }}</strong>
                    </div>

                </div>


                <a href="{{ route('admin.pengguna.show', $selectedPengguna) }}"
                   class="detail-full-button">
                    <i class="bi bi-person-lines-fill"></i>
                    Lihat Detail Lengkap
                </a>

            @else

                <div class="detail-empty">
                    <i class="bi bi-person-badge"></i>
                    <strong>Pilih pengguna</strong>
                    <p>Pilih nama pengguna pada tabel untuk melihat detail akun.</p>
                </div>

            @endif

        </aside>

    </div>

</div>


@push('styles')
<style>

/* HALAMAN */

.user-management {
    width: 100%;
}

.user-page-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 25px;
}

.user-page-heading h2 {
    margin: 0 0 7px;
    color: #203943;
    font-size: 25px;
    font-weight: 800;
}

.user-page-heading p {
    margin: 0;
    color: #849197;
    font-size: 12px;
}

.user-total {
    color: #64777e;
    font-size: 12px;
    white-space: nowrap;
}

.user-total i {
    margin-right: 5px;
}

/* TAB */

.user-tabs {
    display: flex;
    align-items: center;
    gap: 25px;
    overflow-x: auto;
    border-bottom: 1px solid #dce4e7;
    white-space: nowrap;
}

.user-tabs a {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 12px 0;
    border-bottom: 3px solid transparent;
    color: #75858b;
    text-decoration: none;
    font-size: 12px;
    font-weight: 600;
}

.user-tabs a.active {
    border-color: #f36b50;
    color: #d95e45;
}

.user-tabs a span {
    padding: 3px 7px;
    border-radius: 20px;
    background: #eaf0f2;
    color: #63767d;
    font-size: 10px;
}

.user-tabs a .waiting-count {
    background: #fff0e8;
    color: #bd583c;
}

/* FILTER */

.user-filter-panel {
    margin: 17px 0;
}

.user-filter-panel form {
    display: flex;
    align-items: center;
    gap: 9px;
}

.user-search-box {
    display: flex;
    align-items: center;
    flex: 1;
    min-width: 160px;
    height: 41px;
    gap: 9px;
    padding: 0 12px;
    border: 1px solid #dce4e7;
    border-radius: 8px;
    background: #fff;
    color: #8a989e;
}

.user-search-box input {
    width: 100%;
    border: 0;
    outline: none;
    background: transparent;
    color: #344f59;
    font-size: 11px;
}

.user-status-select {
    height: 41px;
    min-width: 155px;
    padding: 0 10px;
    border: 1px solid #dce4e7;
    border-radius: 8px;
    background: #fff;
    color: #64777e;
    font-size: 11px;
}

.user-filter-button,
.user-reset-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 41px;
    padding: 0 14px;
    border: 0;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
    white-space: nowrap;
}

.user-filter-button {
    background: #294958;
    color: #fff;
}

.user-filter-button:hover {
    background: #203943;
}

.user-reset-button {
    background: #eaf0f2;
    color: #52666e;
}

/* GRID TABEL DAN DETAIL */

.user-content-grid {
    display: grid;
    grid-template-columns: minmax(0, 2.4fr) minmax(245px, .85fr);
    align-items: start;
    gap: 20px;
}

.user-table-card,
.user-detail-panel {
    min-width: 0;
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 2px 12px rgba(31, 57, 69, .045);
}

.user-table-card {
    padding: 18px 18px 15px;
}

.user-table-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 15px;
}

.user-table-heading h4 {
    margin: 0 0 4px;
    color: #203943;
    font-size: 14px;
    font-weight: 800;
}

.user-table-heading p {
    margin: 0;
    color: #89969b;
    font-size: 10px;
}

.user-table-heading > span {
    color: #849197;
    font-size: 10px;
    white-space: nowrap;
}

/* TABEL */

.user-table {
    min-width: 700px;
    margin-bottom: 0;
}

.user-table thead th {
    padding: 12px 9px;
    border-bottom: 1px solid #e8edef;
    background: #f7f9f9;
    color: #74858b;
    font-size: 9px;
    font-weight: 700;
    text-transform: uppercase;
    white-space: nowrap;
}

.user-table tbody td {
    padding: 14px 9px;
    border-color: #edf1f2;
    color: #536970;
    font-size: 10px;
    vertical-align: middle;
}

.user-table tbody tr.selected-row {
    background: #fff4ef;
}

/* NAMA DAN AVATAR */

.user-name-link {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #203943;
    text-decoration: none;
    white-space: nowrap;
}

.user-name-link:hover {
    color: #d95e45;
}

.user-name-link strong {
    font-size: 10px;
    font-weight: 800;
}

.user-row-avatar {
    width: 32px;
    height: 32px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    border-radius: 50%;
    background: #e7f0f6;
    color: #3b5d79;
    font-size: 11px;
    font-weight: 800;
}

.user-email {
    color: #344f59;
    font-size: 10px;
    font-weight: 600;
}

.user-email-small {
    color: #8a989e;
    font-size: 9px;
}

.user-role-label {
    color: #53666e;
    font-size: 10px;
}

/* STATUS */

.user-status {
    display: inline-block;
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 700;
    white-space: nowrap;
}

.status-active {
    background: #dff5e7;
    color: #168447;
}

.status-inactive {
    background: #e9ecef;
    color: #58636c;
}

.status-waiting {
    background: #fff0bd;
    color: #986b00;
}

.status-rejected {
    background: #ffe2df;
    color: #c33d35;
}

/* AKSI */

.user-action-list {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 5px;
    min-width: 150px;
}

.user-action-list form {
    margin: 0;
}

.user-action-list button,
.user-action-list a {
    display: inline-block;
    padding: 6px 8px;
    border: 0;
    border-radius: 6px;
    font-family: inherit;
    font-size: 9px;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;
}

.action-approve {
    background: #17a653;
    color: #fff;
}

.action-reject {
    background: #e32d2d;
    color: #fff;
}

.action-toggle {
    background: #ffebe4;
    color: #b7472e;
}

.action-detail {
    background: #e8f5f6;
    color: #16899a;
}

.action-delete {
    background: transparent;
    color: #e32d2d;
}

/* DETAIL PANEL */

.user-detail-panel {
    position: sticky;
    top: 20px;
    padding: 22px;
}

.detail-panel-heading {
    margin-bottom: 20px;
}

.detail-panel-heading h4 {
    margin: 0 0 4px;
    color: #203943;
    font-size: 16px;
    font-weight: 800;
}

.detail-panel-heading span {
    color: #89969b;
    font-size: 10px;
}

.detail-user-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding-bottom: 19px;
    border-bottom: 1px solid #edf1f2;
}

.detail-user-avatar {
    width: 52px;
    height: 52px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    border-radius: 50%;
    background: #ffebe4;
    color: #b7472e;
    font-size: 16px;
    font-weight: 800;
}

.detail-user-header h5 {
    margin: 0 0 5px;
    color: #203943;
    font-size: 13px;
    font-weight: 800;
}

.detail-user-header span {
    color: #819096;
    font-size: 11px;
}

.detail-information {
    display: flex;
    flex-direction: column;
    gap: 17px;
    padding: 20px 0;
}

.detail-information-item {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.detail-information-item small {
    color: #7e8e94;
    font-size: 10px;
    font-weight: 700;
}

.detail-information-item strong {
    overflow-wrap: anywhere;
    color: #344f59;
    font-size: 11px;
    font-weight: 500;
}

.detail-full-button {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 11px;
    border-radius: 8px;
    background: #294958;
    color: #fff;
    text-decoration: none;
    font-size: 10px;
    font-weight: 600;
}

.detail-full-button:hover {
    background: #203943;
    color: #fff;
}

/* DETAIL KOSONG */

.detail-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 300px;
    text-align: center;
}

.detail-empty i {
    margin-bottom: 12px;
    color: #a9b7bc;
    font-size: 35px;
}

.detail-empty strong {
    color: #52666e;
    font-size: 13px;
}

.detail-empty p {
    max-width: 190px;
    margin: 7px 0 0;
    color: #929da1;
    font-size: 10px;
}

/* DATA KOSONG */

.user-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 7px;
    padding: 45px 10px;
    color: #75848a;
}

.user-empty i {
    font-size: 30px;
    color: #aab7bc;
}

.user-empty strong {
    color: #52636a;
    font-size: 13px;
}

.user-empty span {
    font-size: 10px;
}

/* PAGINATION */

.user-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    padding-top: 17px;
}

.user-pagination small {
    color: #849197;
    font-size: 10px;
}

.user-pagination nav {
    font-size: 11px;
}

/* RESPONSIVE */

@media (max-width: 1100px) {
    .user-content-grid {
        grid-template-columns: minmax(0, 1fr);
    }

    .user-detail-panel {
        position: static;
    }

    .detail-information {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 700px) {
    .user-page-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .user-filter-panel form {
        flex-wrap: wrap;
    }

    .user-search-box {
        flex-basis: 100%;
    }

    .user-status-select {
        flex: 1;
    }

    .user-table-card {
        padding: 13px;
    }

    .user-detail-panel {
        padding: 18px;
    }

    .detail-information {
        grid-template-columns: 1fr;
    }

    .user-pagination {
        align-items: flex-start;
        flex-direction: column;
    }
}

</style>
@endpush

@endsection
