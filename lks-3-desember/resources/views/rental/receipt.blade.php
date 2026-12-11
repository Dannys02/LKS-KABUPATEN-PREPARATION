@extends('layouts.app')

@section('content')
    <h2>Cetak Struk</h2>

    <p>Pelanggan: {{ $rental->customer_name }}</p>
    <p>Tanggal meminjam: {{ $rental->rental_date }}</p>
    <p>Tanggal dikembalikan: {{ $rental->return_date }}</p>
    <p>Tanggal dikembalikan: {{ $rental->return_date }}</p>

    <hr />

    <table border="1" cellpadding="8">
        <tr>
            <th>Produk</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
        </tr>

        @foreach ($rental->rentalDetails as $details)
            <tr>
                <td>{{ $details->product?->name }}</td>
                <td>{{ $details->quantity }}</td>
                <td>Rp {{ number_format($details->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>

    <h3>
        Total: Rp {{ number_format($rental->total_price, 0, ',', '.') }}
    </h3>

    <button onclick="window.print()">Cetak Struk</button>
@endsection
