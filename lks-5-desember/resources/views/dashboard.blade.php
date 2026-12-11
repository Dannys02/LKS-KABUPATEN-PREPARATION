@extends('layouts.app')
<style>
    .grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }

    .card {
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
    }
</style>
@section('content')
    <div class="grid g-3 mt-5">
        <div class="card shadow shadow-xl rounded rounded-3 p-4 border border-0">
            <h6 class="fw-bold mb-2">Jumlah kategori</h6>
            <h2 class="text-primary fs-4">{{ $categories }}</h2>
            <p class="text-muted mt-2">kategori yang tersedia</p>
        </div>
        <div class="card shadow shadow-xl rounded rounded-3 p-4 border border-0">
            <h6 class="fw-bold mb-2">Jumlah item</h6>
            <h2 class="text-primary fs-4">{{ $items }}</h2>
            <p class="text-muted mt-2">Item yang tersedia</p>
        </div>
        <div class="card shadow shadow-xl rounded rounded-3 p-4 border border-0">
            <h6 class="fw-bold mb-2">Jumlah transaksi rental</h6>
            <h2 class="text-primary fs-4">{{ $rentals }}</h2>
            <p class="text-muted mt-2">Transaksi yang tersedia</p>
        </div>
        <div class="card shadow shadow-xl rounded rounded-3 p-4 border border-0">
            <h6 class="fw-bold mb-2">Jumlah yang masih disewa</h6>
            <h2 class="text-primary fs-4">{{ $activeRental }}</h2>
            <p class="text-muted mt-2">Transaksi yang masih disewa</p>
        </div>
        <div class="card shadow shadow-xl rounded rounded-3 p-4 border border-0">
            <h6 class="fw-bold mb-2">Jumlah yang dikembalikan</h6>
            <h2 class="text-primary fs-4">{{ $returnRental }}</h2>
            <p class="text-muted mt-2">Transaksi yang sudah dikembalikan</p>
        </div>
    </div>
@endsection
