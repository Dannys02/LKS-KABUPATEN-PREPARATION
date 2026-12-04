@extends('layouts.app')

@section('content')
    <div class="row g-3">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-4 rounded rounded-3">
                <h6 class="text-muted mb-2">Total kategori</h6>
                <h3 class="fw-bold text-primary mb-0">{{ $categories }}</h3>
                <small class="text-muted mt-2">kategori tersedia</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-4 rounded rounded-3">
                <h6 class="text-muted mb-2">Total produk item</h6>
                <h3 class="fw-bold text-primary mb-0">{{ $items }}</h3>
                <small class="text-muted mt-2">Item produk tersedia</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-4 rounded rounded-3">
                <h6 class="text-muted mb-2">Total transaksi</h6>
                <h3 class="fw-bold text-primary mb-0">{{ $rentals }}</h3>
                <small class="text-muted mt-2">Transaksi tersedia</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-4 rounded rounded-3">
                <h6 class="text-muted mb-2">Total sewa</h6>
                <h3 class="fw-bold text-primary mb-0">{{ $activeRental }}</h3>
                <small class="text-muted mt-2">Jumlah masih menyewa</small>
            </div>
        </div>
    </div>
@endsection
