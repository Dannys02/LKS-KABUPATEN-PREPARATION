<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Cetak transaksi rental</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }

        @media print {
            .no-print {
                display: none
            }
        }

        .
    </style>
</head>

<body class="p-4">
    <div class="mb-3 card shadow shadow-sm rounded rounded-3 border border-0 p-4 flex flex-column">
        <h4 class="fw-bold mb-4">Cetak transaksi rental</h4>

        <div class="grid">
            <div>
                <h5>Kode transaksi:</h5>
                <p class="text-muted">{{ $rentalShow->rental_code }}</p>
            </div>
            <div>
                <h5>Nama:</h5>
                <p class="text-muted">{{ $rentalShow->renter_name }}</p>
            </div>
            <div>
                <h5>No HP:</h5>
                <p class="text-muted">{{ $rentalShow->renter_phone }}</p>
            </div>
            <div>
                <h5>Jumlah produk:</h5>
                <p class="text-muted">{{ $rentalShow->quantity }}</p>
            </div>
            <div>
                <h5>Produk yang dipinjam:</h5>
                <p class="text-muted">{{ $rentalShow->item?->name }}</p>
            </div>
            <div>
                <h5>Durasi penyewaan:</h5>
                <p class="text-muted">{{ $rentalShow->duration_days }} hari</p>
            </div>
            <div>
                <h5>Total harga:</h5>
                <p class="text-muted">Rp {{ number_format($rentalShow->total_price, 0, ',', '.') }}</p>
            </div>
            <div>
                <h5>Tanggal meminjam:</h5>
                <p class="text-muted">{{ $rentalShow->rental_date->translatedFormat('d F Y') }}</p>
            </div>
            <div>
                <h5>Status:</h5>
                <p class="badge bg-primary-subtle text-primary border border-primary-subtle py-2 px-4">
                    {{ $rentalShow->status }}</p>
            </div>
        </div>
    </div>

    <a href="{{ route('rentals.index') }}" class="btn btn-secondary text-white">
        Kembali
    </a>

    <button onclick="window.print()" class="btn btn-primary text-white">
        Cetak
    </button>
</body>

</html>
