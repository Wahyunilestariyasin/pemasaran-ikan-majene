@extends('roles.layout')
@section('title', 'Katalog Ikan')
@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-0">Katalog Ikan</h3>
            <small class="text-muted">Pilih ikan dan pesan langsung. Pengelola mengonfirmasi maksimal 1 jam.</small>
        </div>
        <a href="{{ route('pembeli.pesanan.index') }}" class="btn btn-outline-primary btn-sm mt-2 mt-md-0"><i
                class="bi bi-cart-check"></i> Pesanan Saya</a>
    </div>

    @include('partials.filter-katalog', ['action' => route('pembeli.katalog')])

    <div class="row g-4">
        @forelse ($ikans as $ikan)
            <div class="col-md-6 col-lg-4">@include('partials.kartu-ikan', ['ikan' => $ikan, 'mode' => 'pembeli'])</div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-water text-secondary icon-3rem"></i>
                <h5 class="mt-3">Ikan tidak ditemukan</h5>
                <p class="text-muted">Coba ubah kata kunci atau filter pencarian.</p>
            </div>
        @endforelse
    </div>
    <div class="mt-4">{{ $ikans->links() }}</div>
@endsection
@push('scripts')
    @include('partials.refresh-katalog')
@endpush
