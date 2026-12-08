<!DOCTYPE html>
<html>

<head>
    @vite(['resources/css/app.css'])
    <title>Halaman Laporan</title>
    <style>
        .grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .status {
            width: fit-content;
        }

        @media print {
            .btn {
                display: none;
            }

            .grid {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }
        }
    </style>
</head>

<body class="p-4">
    <h2 class="fw-bold fs-3 text-primary text-center mb-5">Laporan transaksi RentalApp</h2>

    <div class="mb-3">
        <form action="{{ route('rentals.report') }}" method="GET">
            <div class="d-flex align-items-center justify-content-between gap-2">
                <h2 class="fw-bold">Total omset: Rp {{ number_format($subtotal, 0, ',', '.') }}</h2>

                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div class="form-group">
                        <label class="form-label">Tanggal awal</label>
                        <input class="form-control" type="date" name="start_date"
                            value="{{ request('start_date') }}" />
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal akhir</label>
                        <input class="form-control" type="date" name="end_date" value="{{ request('end_date') }}" />
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select class="form-control" name="status">
                            <option value="">Semua status</option>
                            <option value="disewa" {{ request()->status == 'disewa' ? 'selected' : '' }}>Disewa</option>
                            <option value="dikembalikan" {{ request()->status == 'dikembalikan' ? 'selected' : '' }}>
                                Dikembalikan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <input class="form-control" type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama pelanggan" />
                    </div>

                    <button type="submit" class="mt-auto btn btn-primary text-white">
                        Cari
                    </button>

                    @if (request('search'))
                        <a href="{{ route('rentals.report') }}" type="submit"
                            class="mt-auto btn btn-outline-secondary">
                            Reset
                        </a>
                    @endif
                </div>
            </div>

        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode transaksi</th>
                    <th>Nama Pelanggan</th>
                    <th>No HP</th>
                    <th>Item</th>
                    <th>Jumlah</th>
                    <th>Tanggal pinjam</th>
                    <th>Total harga</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rentals as $rental)
                    <tr>
                        <td class="fw-bold">{{ $rental->rental_code }}</td>
                        <td>{{ $rental->renter_name }}</td>
                        <td>{{ $rental->renter_phone }}</td>
                        <td>{{ $rental->item?->name }}</td>
                        <td>{{ $rental->quantity }}</td>
                        <td>{{ Carbon\Carbon::parse($rental->rental_date)->format('d F Y') }}</td>
                        <td>{{ $rental->total_price }}</td>
                        <td>
                            <span
                                class="badge py-2 px-4 rounded-3 {{ $rental->status == 'dikembalikan' ? 'bg-success-subtle border border-success-subtle text-success' : 'bg-primary-subtle border border-primary-subtle text-primary' }}">{{ $rental->status }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">Data tidak ada atau tidak drentalukan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <a href="{{ route('rentals.index') }}" class="mt-3 btn btn-outline-secondary">
        Kembali
    </a>
</body>

</html>
