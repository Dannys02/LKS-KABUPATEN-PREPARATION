<!DOCTYPE html>
<html>

<head>
    @vite(['resources/css/app.css'])
    <title>Halaman Cetak</title>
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
    <h2 class="fw-bold mb-3">Cetak Nota</h2>
    <div class="grid">
        <div class="p-4 card shadow-sm border-0 rounded-3">
            <h2 class="fs-4 fw-bold">
                Kode transaksi:
            </h2>
            <span class="fs-4 text-muted fw-bold">
                {{ $rental->rental_code ?? 'gak ada' }}
            </span>
        </div>
        <div class="p-4 card shadow-sm border-0 rounded-3">
            <h2 class="fs-4 fw-bold">
                Nama pelanggan:
            </h2>
            <span class="fs-4 text-muted fw-bold">
                {{ $rental->renter_name ?? 'gak ada' }}
            </span>
        </div>
        <div class="p-4 card shadow-sm border-0 rounded-3">
            <h2 class="fs-4 fw-bold">
                Nomor HP pelanggan:
            </h2>
            <span class="fs-4 text-muted fw-bold">
                {{ $rental->renter_phone ?? 'gak ada' }}
            </span>
        </div>
        <div class="p-4 card shadow-sm border-0 rounded-3">
            <h2 class="fs-4 fw-bold">
                Jumlah barang di sewa:
            </h2>
            <span class="fs-4 text-muted fw-bold">
                {{ $rental->quantity ?? 0 }}
            </span>
        </div>
        <div class="p-4 card shadow-sm border-0 rounded-3">
            <h2 class="fs-4 fw-bold">
                Barang yang disewa:
            </h2>
            <span class="fs-4 text-muted fw-bold">
                {{ $rental->item?->name ?? 'gak ada' }}
            </span>
        </div>
        <div class="p-4 card shadow-sm border-0 rounded-3">
            <h2 class="fs-4 fw-bold">
                Durasi hari:
            </h2>
            <span class="fs-4 text-muted fw-bold">
                {{ $rental->duration_days ?? 'gak ada' }}
            </span>
        </div>
        <div class="p-4 card shadow-sm border-0 rounded-3">
            <h2 class="fs-4 fw-bold">
                Total harga:
            </h2>
            <span class="fs-4 text-muted fw-bold">
                {{ $rental->total_price ?? 'gak ada' }}
            </span>
        </div>
        <div class="p-4 card shadow-sm border-0 rounded-3">
            <h2 class="fs-4 fw-bold">
                Tanggal sewa:
            </h2>
            <span class="fs-4 text-muted fw-bold">
                {{ $rental->rental_date ?? 'gak ada' }}
            </span>
        </div>
        <div class="p-4 card shadow-sm border-0 rounded-3">
            <h2 class="fs-4 fw-bold">
                Status:
            </h2>
            <span
                class="badge status py-1 px-2 rounded-3 {{ $rental->status == 'dikembalikan' ? 'bg-success-subtle text-success border-success-subtle' : 'bg-primary-subtle text-primary border-primary-subtle' }}">
                {{ $rental->status ?? 'gak ada' }}
            </span>
        </div>
    </div>

    <button onclick="window.print()" class="mt-3 btn btn-primary text-white">
        Cetak
    </button>

    <a href="{{ route('rentals.index') }}" class="mt-3 btn btn-outline-secondary">
        Kembali
    </a>
</body>


</html>
