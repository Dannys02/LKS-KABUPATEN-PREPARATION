<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Halaman cetak nota</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        table {
            width: fit-content !important;
        }

        th,
        td {
            width: 340px;
            padding: 20px !important;
            font-weight: bold;
        }

        @media print {
            .btn {
                display: none;
            }
        }
    </style>
</head>

<body class="p-4">
    <h2 class="mb-5 text-center fw-bold">Cetak Nota</h2>
    <div class="d-flex justify-content-center align-items-center">
        <table class="d-flex table table-hover table-striped align-middle">
            <thead class="table-light">
                <tr class="d-flex flex-column">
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
                        No HP
                    </th>
                    <th>
                        Jumlah
                    </th>
                    <th>
                        Durasi hari
                    </th>
                    <th>
                        Tanggal sewa
                    </th>
                    <th>
                        Total harga
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr class="d-flex flex-column">
                    <td>
                        {{ $rental->rental_code }}
                    </td>
                    <td>
                        {{ $rental->item?->name }}
                    </td>
                    <td>
                        {{ $rental->renter_name }}
                    </td>
                    <td>
                        {{ $rental->renter_phone }}
                    </td>
                    <td>
                        {{ $rental->quantity }} unit
                    </td>
                    <td>
                        {{ $rental->duration_days }} hari
                    </td>
                    <td>
                        {{ \Carbon\Carbon::parse($rental->rental_date)->format('d F Y') }}
                    </td>
                    <td class="fw-bold">
                        Rp {{ number_format($rental->total_price, 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        <button onclick="window.print()" type="submit" class="btn btn-primary text-white">
            Cetak
        </button>

        <a href="{{ route('rentals.index') }}" class="btn btn-outline-secondary">
            Kembali
        </a>
    </div>
</body>

</html>
