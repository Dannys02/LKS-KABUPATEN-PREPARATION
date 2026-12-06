@extends('layouts.app')
@section('content')
    <style>
        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-10px);
        }
    </style>
    <h2>Halaman Dashboard</h2>
    <div class="grid">
        <div class="p-4 card card-hover shadow-sm border border-0 rounded rounded-3">
            <h5>Jumlah kategori</h5>
            <span class="text-primary fs-4 fw-bold">{{ $categories }}</span>
            <p class="text-muted">
                Kategori yang tersedia
            </p>
        </div>

        <div class="p-4 card card-hover shadow-sm border border-0 rounded rounded-3">
            <h5>Jumlah peralatan</h5>
            <span class="text-primary fs-4 fw-bold">{{ $equipments }}</span>
            <p class="text-muted">
                Peralatan yang tersedia
            </p>
        </div>

        <div class="p-4 card card-hover shadow-sm border border-0 rounded rounded-3">
            <h5>Jumlah transaksi</h5>
            <span class="text-primary fs-4 fw-bold">{{ $rentals }}</span>
            <p class="text-muted">
                Transaksi yang tersedia
            </p>
        </div>

        <div class="p-4 card card-hover shadow-sm border border-0 rounded rounded-3">
            <h5>Jumlah transaksi disewa</h5>
            <span class="text-primary fs-4 fw-bold">{{ $activeRental }}</span>
            <p class="text-muted">
                Transaksi yang disewa
            </p>
        </div>

        <div class="p-4 card card-hover shadow-sm border border-0 rounded rounded-3">
            <h5>Jumlah transaksi dikembalikan</h5>
            <span class="text-primary fs-4 fw-bold">{{ $doneRental }}</span>
            <p class="text-muted">
                Transaksi yang dikembalikan
            </p>
        </div>
    </div>

    <div class="mt-5 card shadow-sm border-0 rounded-3">
        <div class="p-4 ">
            <h2>Daftar stok peralatan menipis</h2>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama peralatan</th>
                        <th>Kategori peralatan</th>
                        <th>stok</th>
                        <th>harga per hari</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-light">
                    @forelse ($lowStocks as $equipment)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $equipment->name }}</td>
                            <td>{{ $equipment->category?->name }}</td>
                            <td>
                                <span class="badge text-danger bg-danger-subtle border-danger-subtle py-2 px-4">
                                    Stok tersisa {{ $equipment->stock }}
                                </span>
                            </td>
                            <td>Rp {{ number_format($equipment->price_per_day, 0, ',', '.') }}</td>
                            <td>
                                <div class="d-flex align-items-center justify-content-center gap-2">
                                    @if (isset($equipmentEdit))
                                        <a href="{{ route('equipments.edit', $equipment->id) }}" class="btn btn-warning">
                                            Edit
                                        </a>
                                    @else
                                        <a href="{{ route('equipments.show', $equipment->id) }}"
                                            class="btn btn-primary text-white">
                                            Detail
                                        </a>

                                        <a href="{{ route('equipments.edit', $equipment->id) }}" class="btn btn-warning">
                                            Edit
                                        </a>

                                        <form action="{{ route('equipments.destroy', $equipment->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger text-white">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                Tidak ada data atau tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
