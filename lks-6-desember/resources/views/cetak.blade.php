<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Halaman Cetak</title>
    @vite(['resources/css/app.css', 'resources/css/app.css'])
    <style>
        @media print {
            .cetak {
                display: none;
            }
        }
    </style>
</head>

<body class="p-4">
    <h2 class="fw-bold mb-5 text-center">Nota transaksi</h2>
    <div class="row g-md-3">
        <div class="col-md-3 d-flex flex-column">
            <h4 class="fw-bold fs-5">No Transaksi:</h4>
            <span class="text-muted fw-bold">
                {{ $rentalCetak->rental_code }}
            </span>
        </div>
        <div class="col-md-3 d-flex flex-column">
            <h4 class="fw-bold fs-5">Nama:</h4>
            <span class="text-muted fw-bold">
                {{ $rentalCetak->equipment?->name }}
            </span>
        </div>
        <div class="col-md-3 d-flex flex-column">
            <h4 class="fw-bold fs-5">No HP:</h4>
            <span class="text-muted fw-bold">
                {{ $rentalCetak->customer_phone }}
            </span>
        </div>
        <div class="col-md-3 d-flex flex-column">
            <h4 class="fw-bold fs-5">Jumlah:</h4>
            <span class="text-muted fw-bold">
                {{ $rentalCetak->quantity }}
            </span>
        </div>
        <div class="col-md-3 d-flex flex-column">
            <h4 class="fw-bold fs-5">Tanggal sewa:</h4>
            <span class="text-muted fw-bold">
                {{ \Carbon\Carbon::parse($rentalCetak->rental_date)->format('d F Y') }}
            </span>
        </div>
        <div class="col-md-3 d-flex flex-column">
            <h4 class="fw-bold fs-5">Tanggal dikembalikan:</h4>
            <span class="text-muted fw-bold">
                {{ \Carbon\Carbon::parse($rentalCetak->return_date)->format('d F Y') }}
            </span>
        </div>
        <div class="col-md-3 d-flex flex-column">
            <h4 class="fw-bold fs-5">Total harga:</h4>
            <span class="text-muted fw-bold">
                Rp {{ number_format($rentalCetak->total_price, 0, ',', '.') }}
            </span>
        </div>
        <div class="col-md-3">
            <h4 class="fw-bold fs-5">Status:</h4>
            <span class="badge text-primary bg-primary-subtle border-primary-subtle py-2 px-4">
                {{ $rentalCetak->status }}
            </span>
        </div>
    </div>

    <button onclick="window.print()" class="cetak btn btn-primary text-white fw-bold mt-5">
        Cetak nota
    </button>

    <a href="{{ route('rentals.index') }}" class="cetak btn btn-secondary text-white fw-bold mt-5">
        Kembali
    </a>

</body>

</html>
