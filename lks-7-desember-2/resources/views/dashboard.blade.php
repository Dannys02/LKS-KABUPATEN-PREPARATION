@extends('layouts.app')

@section('content')
<style>
    .grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
    }
</style>
    <h2 class="fw-bold mb-3">Halaman Dashboard</h2>
    <div class="grid gap-3">
        <div class="p-4 card shadow-sm border-0 rounded-3">
            <h5 class="fw-bold ">Jumlah kategori</h5>
            <span class="text-primary fs-2 fw-bold">{{ $category }}</span>
            <p class="text-muted">Kategori yang tersedia</p>
        </div>
        <div class="p-4 card shadow-sm border-0 rounded-3">
            <h5 class="fw-bold ">Jumlah item</h5>
            <span class="text-primary fs-2 fw-bold">{{ $item }}</span>
            <p class="text-muted">Item yang tersedia</p>
        </div>
        <div class="p-4 card shadow-sm border-0 rounded-3">
            <h5 class="fw-bold ">Jumlah transaksi</h5>
            <span class="text-primary fs-2 fw-bold">{{ $rental }}</span>
            <p class="text-muted">Transaksi yang tersedia</p>
        </div>
        <div class="p-4 card shadow-sm border-0 rounded-3">
            <h5 class="fw-bold ">Jumlah sewa</h5>
            <span class="text-primary fs-2 fw-bold">{{ $activeRental }}</span>
            <p class="text-muted">Transaksi sewa tersedia</p>
        </div>
        <div class="p-4 card shadow-sm border-0 rounded-3">
            <h5 class="fw-bold ">Jumlah dikembalikan</h5>
            <span class="text-primary fs-2 fw-bold">{{ $returnRental }}</span>
            <p class="text-muted">Transaksi kembali yang tersedia</p>
        </div>
    </div>

    <div class="mt-4 card shadow-sm border-0 rounded-3">
        <div class="">
            <h2 class="fw-bold">Daftar item dengan stok dibawah 5</h2>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama item</th>
                        <th>Kategori</th>
                        <th>jumlah stok</th>
                        <th>harga / hari</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($lowStock as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->category?->name }}</td>
                            <td>{{ $item->stock }}</td>
                            <td>{{ $item->price_per_day }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center" colspan="6">Tidak ada data atau tidak ditemukan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
