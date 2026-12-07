<!DOCTYPE html>
<html>

<head>
    @vite(['resources/css/app.css'])
    <style>
        @media print {
            .btn {
                display: none;
            }
        }
    </style>
</head>

<body class="p-4">
    <h2 class="fw-bold mb-5">Cetak Nota</h2>
    <div class="row g-3 mb-3 p-4 shadow-sm border-0 rounded-5">
        <div class="col-md-3">
            <h6 class="fs-4">Nama pelanggan:</h6>
            <span class="fw-bold text-muted">{{ $rentalCetak->customer_name }}</span>
        </div>
        <div class="col-md-3">
            <h6 class="fs-4">No HP:</h6>
            <span class="fw-bold text-muted">{{ $rentalCetak->customer_phone }}</span>
        </div>
        <div class="col-md-3">
            <h6 class="fs-4">Jumlah sewa:</h6>
            <span class="fw-bold text-muted">{{ $rentalCetak->quantity }}</span>
        </div>
        <div class="col-md-3">
            <h6 class="fs-4">Tanggal pinjam:</h6>
            <span class="fw-bold text-muted">{{ $rentalCetak->rental_date }}</span>
        </div>
        <div class="col-md-3">
            <h6 class="fs-4">Tanggal kembalikan:</h6>
            <span class="fw-bold text-muted">{{ $rentalCetak->return_date }}</span>
        </div>
        <div class="col-md-3">
            <h6 class="fs-4">Durasi hari:</h6>
            <span class="fw-bold text-muted">{{ $rentalCetak->duration }} hari</span>
        </div>
        <div class="col-md-3">
            <h6 class="fs-4">Total harga:</h6>
            <span class="fw-bold text-muted">{{ $rentalCetak->total_price }}</span>
        </div>
        <div class="col-md-3">
            <h6 class="fs-4">Status:</h6>
            <span
                class="py-2 px-4 {{ $rentalCetak->status == 'dikembalikan' ? 'badge bg-success-subtle border-success-subtle text-success' : 'badge bg-primary-subtle border-primary-subtle text-primary' }}">{{ $rentalCetak->status }}</span>
        </div>
    </div>

    <button onclick="window.print()" class="btn btn-primary text-white">
        Cetak
    </button>
    <a href="{{ route('rentals.index') }}" class="btn btn-outline-secondary">
        Kembali
    </a>
</body>

</html>
