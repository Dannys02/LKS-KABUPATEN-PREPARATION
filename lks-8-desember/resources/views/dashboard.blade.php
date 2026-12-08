@extends('layouts.app')

@section('content')
    <style>
        .grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
        }

        @media (max-width: 575px) {
            .grid {
                grid-template-columns: repeat(1, 1fr);
            }
        }
    </style>
    <h2 class="fw-bold mb-3">Manajemen Dashboard</h2>

    <div class="grid gap-3">
        <div class="card shadow-sm rounded-4 border-0 p-3">
            <h4 class="fw-bold mb-2">Kategori</h4>
            <span class="text-primary fs-3 fw-bold mb-2">{{ $category }}</span>
            <p class="text-muted">
                Kategori yang tersedia
            </p>
        </div>
        <div class="card shadow-sm rounded-4 border-0 p-3">
            <h4 class="fw-bold mb-2">Item barang</h4>
            <span class="text-primary fs-3 fw-bold mb-2">{{ $item }}</span>
            <p class="text-muted">
                Item yang tersedia
            </p>
        </div>
        <div class="card shadow-sm rounded-4 border-0 p-3">
            <h4 class="fw-bold mb-2">Transaksi Rental</h4>
            <span class="text-primary fs-3 fw-bold mb-2">{{ $rental }}</span>
            <p class="text-muted">
                Transaksi yang tersedia
            </p>
        </div>
        <div class="card shadow-sm rounded-4 border-0 p-3">
            <h4 class="fw-bold mb-2">Transaksi Aktif</h4>
            <span class="text-primary fs-3 fw-bold mb-2">{{ $activeRental }}</span>
            <p class="text-muted">
                Jumlah transaksi disewa
            </p>
        </div>
        <div class="card shadow-sm rounded-4 border-0 p-3">
            <h4 class="fw-bold mb-2">Transaksi selesai</h4>
            <span class="text-primary fs-3 fw-bold mb-2">{{ $returnRental }}</span>
            <p class="text-muted">
                Jumlah transaksi dikembalikan
            </p>
        </div>
    </div>

    <div class="mt-5 shadow-sm rounded-3 border-0 p-4">
        <div class="mb-3 d-flex align-items-center justify-content-start">
            <h2 class="fw-bold">
                Daftar Item dengan stok dibawah 10
            </h2>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Harga/hari</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>{{ $items->firstItem() + $loop->index }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->category?->name }}</td>
                            <td>Rp {{ number_format($item->price_per_day, 0, ',', '.') }}</td>
                            <td>{{ $item->stock }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Data tidak ada atau tidak ditemukan</td>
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
