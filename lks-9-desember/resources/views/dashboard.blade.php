@extends('layouts.app')

@section('content')
    <style>
        .grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }
    </style>
    <h2 class="fw-bold mb-5">Manajemen Dashboard</h2>
    <div class="grid">
        <div class="card shadow-sm p-4 border-0 rounded-4">
            <h4 class="fw-bold">
                Jumlah kategori
            </h4>
            <span class="text-primary fs-3 fw-bold">{{ $category }}</span>
            <p class="text-muted">
                Kategori yang tersedia
            </p>
        </div>
        <div class="card shadow-sm p-4 border-0 rounded-4">
            <h4 class="fw-bold">
                Jumlah Item
            </h4>
            <span class="text-primary fs-3 fw-bold">{{ $item }}</span>
            <p class="text-muted">
                Item yang tersedia
            </p>
        </div>
        <div class="card shadow-sm p-4 border-0 rounded-4">
            <h4 class="fw-bold">
                Jumlah Transaksi
            </h4>
            <span class="text-primary fs-3 fw-bold">{{ $rental }}</span>
            <p class="text-muted">
                Transaksi yang tersedia
            </p>
        </div>
        <div class="card shadow-sm p-4 border-0 rounded-4">
            <h4 class="fw-bold">
                Transaksi disewa
            </h4>
            <span class="text-primary fs-3 fw-bold">{{ $activeRental }}</span>
            <p class="text-muted">
                Transaksi yang disewa
            </p>
        </div>
        <div class="card shadow-sm p-4 border-0 rounded-4">
            <h4 class="fw-bold">
                Transaksi dikembalikan
            </h4>
            <span class="text-primary fs-3 fw-bold">{{ $returnRental }}</span>
            <p class="text-muted">
                Transaksi yang dikembalikan
            </p>
        </div>
    </div>

    <div class="card shadow-sm rounded-3 border-0 p-4">
        <div class="d-flex justify-content-start align-items-center">
            <h2 class="fw-bold">
                Daftar stok item dibawah 10
            </h2>
        </div>

        <div class="mt-3 table-responsive">
            <table class="table table-hover table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>
                            No
                        </th>
                        <th>
                            Nama Item
                        </th>
                        <th>
                            Kategori
                        </th>
                        <th>
                            Harga/hari
                        </th>
                        <th>
                            Stok
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>
                                {{ $items->firstItem() + $loop->index }}
                            </td>
                            <td>
                                {{ $item->name }}
                            </td>
                            <td>
                                {{ $item->category?->name }}
                            </td>
                            <td>
                                Rp {{ number_format($item->price_per_day, 0, ',', '.') }}
                            </td>
                            <td>
                                {{ $item->stock }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                Tidak ada data atau tidak ditemukan
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>

            <div class="mt-3">
                {{ $items->links() }}
            </div>
        </div>
    </div>
@endsection
