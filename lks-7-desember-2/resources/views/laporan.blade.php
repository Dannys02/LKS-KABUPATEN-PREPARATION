<!DOCTYPE html>
<html>

<head>
    @vite(['resources/css/app.css'])
    <style>
        /* CSS khusus agar saat diprint hanya muncul judul, tabel, dan total */
        @media print {
            .no-print {
                display: none !important;
            }

            .card {
                box-shadow: none !important;
                border: none !important;
            }
        }
    </style>
</head>

<body class="p-4">
    <h2 class="text-primary text-center fs-2 fw-bold mb-4">Laporan transaksi RentalApp</h2>

    <div class="card shadow-sm border-0 rounded-3 p-3">
        <!-- Bagian Filter & Tombol Cetak (Hilang saat diprint karena ada class no-print) -->
        <div class="no-print mb-3">
            <form action="{{ route('rentals.report') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="form-label">Dari tanggal:</label>
                    <input value="{{ request('start_date') }}" class="form-control" type="date" name="start_date" />
                </div>

                <div class="col-md-2">
                    <label class="form-label">Ke tanggal:</label>
                    <input value="{{ request('end_date') }}" class="form-control" type="date" name="end_date" />
                </div>

                <div class="col-md-2">
                    <label class="form-label">Status:</label>
                    <select class="form-control" name="status">
                        <option value="">Semua status</option>
                        <option value="disewa" {{ request('status') == 'disewa' ? 'selected' : '' }}>Disewa</option>
                        <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>
                            Dikembalikan</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Cari:</label>
                    <input class="form-control" type="search" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama pelanggan..." />
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary text-white">Filter</button>

                    @if (request('start_date') || request('end_date') || request('status') || request('search'))
                        <a href="{{ route('rentals.report') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif

                    <button type="button" onclick="window.print()" class="btn btn-success ms-auto">Cetak</button>
                </div>
            </form>
        </div>

        <!-- Bagian Tabel (Ikut tercetak) -->
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama pelanggan</th>
                        <th>Item dipinjam</th>
                        <th>Jumlah</th>
                        <th>Tanggal pinjam</th>
                        <th>Tanggal kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($rentals as $rental)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $rental->customer_name }}</td>
                            <td>{{ $rental->item?->name }}</td>
                            <td>{{ $rental->quantity }}</td>
                            <td>{{ Carbon\Carbon::parse($rental->rental_date)->format('d F Y') }}</td>
                            <td>{{ Carbon\Carbon::parse($rental->return_date)->format('d F Y') }}</td>
                            <td>
                                <span
                                    class="py-2 px-4 {{ $rental->status == 'dikembalikan' ? 'badge bg-success-subtle text-success' : 'badge bg-primary-subtle text-primary' }}">
                                    {{ $rental->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center" colspan="7">Tidak ada data atau tidak ditemukan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Bagian Total Pendapatan di Bawah Tabel (Ikut tercetak) -->
        <div class="mt-3 text-end">
            <h4 class="fw-bold">Total pendapatan: <span class="text-success">Rp
                    {{ number_format($subtotal, 0, ',', '.') }}</span></h4>
        </div>
    </div>

    <!-- Tombol Kembali (Hilang saat diprint karena ada class no-print) -->
    <a href="{{ route('rentals.index') }}" class="mt-4 btn btn-outline-secondary no-print">
        Kembali
    </a>
</body>

</html>
