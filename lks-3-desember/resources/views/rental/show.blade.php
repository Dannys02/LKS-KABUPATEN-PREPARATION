@extends('layouts.app')

@section('content')
    <div>
        <h2>Detail data rental: {{ $rental->customer_name }}</h2>
        <p>Tanggal sewa: {{ $rental->rental_date }}</p>
        <p>Tanggal dikembalikan: {{ $rental->return_date }}</p>
        <p>Total harga: {{ number_format($rental->total_price, 0, ',', '.') }}</p>
        <p>Status: {{ $rental->status }}</p>
        <a href={{ route('rentals.receipt', $rental->id) }}>
            cetak struk
        </a>

        @if ($rental->status !== 'dikembalikan')
            <form action={{ route('rentals.return', $rental->id) }} method="POST">
                @csrf
                @method('PATCH')

                <button type="submit">Kembalikan</button>
            </form>
        @endif
    </div>

    @if (isset($rental))
        <form action="{{ route('rental.details.store', $rental->id) }}" method="POST">
            @csrf

            <select name="product_id">
                <option value="">--- Pilih Produk ---</option>
                @foreach ($products as $p)
                    <option value="{{ $p->id }}">
                        {{ $p->name }} - Rp{{ $p->price }} - Stok {{ $p->stock }}
                    </option>
                @endforeach
            </select>

            <input type="number" name="quantity" value="{{ old('quantity') }}" min="1" placeholder="Jumlah" />
            @error('quantity')
                <span>{{ $message }}</span>
            @enderror


            <button type="submit">Tambah produk</button>
        </form>
    @endif
@endsection
