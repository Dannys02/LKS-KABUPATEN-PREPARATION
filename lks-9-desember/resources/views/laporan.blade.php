<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Halaman laporan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {

            .btn,
            .not-print {
                display: none !important;
            }
        }
    </style>
</head>

<body class="p-4">
    <div class="d-flex justify-content-between align-items-center">
        <h2 class="not-print fw-bold text-center">Laporan transaksi RentalApp</h2>

        <div class="d-flex align-items-center gap-2">
            <button onclick="window.print()" class="btn btn-primary text-white">
                Cetak Laporan
            </button>

            <a href="{{ route('rentals.index') }}" class="btn btn-outline-secondary">
                Kembali
            </a>
        </div>

    </div>

    <div class="mt-5 card shadow-sm rounded-3 border-0 p-4">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="fw-bold">
                Total Omset: <span class="">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
            </h2>

            <form action="{{ route('rentals.report') }}" method="GET">
                <div class="not-print d-flex gap-2 align-items-center ">
                    <div class="form-group">
                        <label class="form-label" for="status">Tanggal sewa:</label>
                        <input class="form-control" type="date" name="start_date"
                            value="{{ request('start_date') }}" />
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="status">Tanggal kembali:</label>
                        <input class="form-control" type="date" name="end_date" value="{{ request('end_date') }}" />
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="status">Status:</label>
                        <select name="status" class="form-control">
                            <option value="">Semua status</option>
                            <option value="disewa" {{ request('status' == 'disewa') ? 'selected' : '' }}>Disewa</option>
                            <option value="dikembalikan" {{ request('status' == 'dikembalikan') ? 'selected' : '' }}>
                                Dikembalikan</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="search">Cari nama pelanggan:</label>
                        <input type="text" class="form-control" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama pelanggan..." />
                    </div>

                    <div class="mt-auto">
                        <button type="submit" class="btn btn-primary text-white">
                            Cari
                        </button>

                        @if (request('start_date') || request('end_date') || request('status') || request('search'))
                            <a href="{{ route('rentals.report') }}" class="btn btn-outline-secondary">
                                Reset
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <div class="mt-3 table-responsive">
            <table class="table table-hover table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>
                            No
                        </th>
                        <th>
                            Item
                        </th>
                        <th>
                            Nama pelanggan
                        </th>
                        <th>
                            Jumlah
                        </th>
                        <th>
                            Durasi hari
                        </th>
                        <th>
                            Total harga
                        </th>
                        <th>
                            Tanggal sewa
                        </th>
                        <th>
                            Status
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rentals as $rental)
                        <tr>
                            <td>
                                {{ $rentals->firstItem() + $loop->index }}
                            </td>
                            <td>
                                {{ $rental->item?->name }}
                            </td>
                            <td class="fw-bold">
                                {{ $rental->renter_name }}
                            </td>
                            <td>
                                {{ $rental->quantity }}
                            </td>
                            <td>
                                {{ $rental->duration_days }} hari
                            </td>
                            <td class="fw-bold">
                                Rp {{ number_format($rental->total_price, 0, ',', '.') }} hari
                            </td>
                            <td class="fw-bold">
                                {{ \Carbon\Carbon::parse($rental->rental_date)->format('d F Y') }}
                            </td>
                            <td>
                                <span
                                    class="badge py-2 px-4 {{ $rental->status == 'dikembalikan' ? 'bg-success-subtle border-success-subtle text-success' : 'bg-primary-subtle border-primary-subtle text-primary' }}">{{ $rental->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                Tidak ada data atau tidak ditemukan
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>
</body>

</html>
