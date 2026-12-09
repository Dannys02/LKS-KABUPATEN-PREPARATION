@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center">
        <h2 class="fw-bold mb-5">
            Manajemen Rental
        </h2>

        <a href="{{ route('rentals.report') }}" class="btn btn-primary text-white">
            Lihat laporan
        </a>
    </div>

    <form action="{{ isset($rentalEdit) ? route('rentals.update', $rentalEdit->id) : route('rentals.store') }}" method="POST"
        enctype="multipart/form-data">
        @csrf

        @isset($rentalEdit)
            @method('PUT')
        @endisset

        <div class="d-flex flex-column gap-3">
            <div class="form-group">
                <label class="form-label" for="item_id">Pilih item:</label>
                <select id="item_id" name="item_id" class="form-control">
                    <option value="">-- Pilih item --</option>
                    @foreach ($items as $item)
                        <option value="{{ $item->id }}" data-price="{{ $item->price_per_day }}"
                            {{ old('item_id', $rentalEdit->item_id ?? '') == $item->id ? 'selected' : '' }}>
                            {{ $item->name }} - (Rp {{ number_format($item->price_per_day, 0, ',', '.') }} - Stok:
                            {{ $item->stock }})
                        </option>
                    @endforeach
                </select>
                @error('item_id')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="renter_name">Nama pelanggan:</label>
                <input class="form-control" type="text" name="renter_name"
                    value="{{ old('renter_name', $rentalEdit->renter_name ?? '') }}" placeholder="Masukan nama pelanggan" />
                @error('renter_name')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="renter_phone">No HP:</label>
                <input class="form-control" type="text" name="renter_phone"
                    value="{{ old('renter_phone', $rentalEdit->renter_phone ?? '') }}" placeholder="Masukan No HP" />
                @error('renter_phone')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="quantity">Jumlah item:</label>
                <input id="quantity" class="form-control" type="number" name="quantity"
                    value="{{ old('quantity', $rentalEdit->quantity ?? '') }}" placeholder="Contoh: 10" />
                @error('quantity')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="duration_days">Durasi hari:</label>
                <input id="duration_days" class="form-control" type="number" name="duration_days"
                    value="{{ old('duration_days', $rentalEdit->duration_days ?? '') }}" placeholder="Contoh: 1" />
                @error('duration_days')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="rental_date">Tanggal sewa:</label>
                <input class="form-control" type="date" name="rental_date"
                    value="{{ old('rental_date', \Carbon\Carbon::parse($rentalEdit->rental_date ?? '')->format('Y-m-d') ?? null) }}" />
                @error('rental_date')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="alert alert-primary">
                Estimasi harga:
                <strong id="total">
                    0
                </strong>
            </div>
        </div>

        @if (isset($rentalEdit))
            <button type="submit" class="mt-3 btn btn-warning">
                Edit
            </button>
            <a href="{{ route('rentals.index') }}" class="mt-3 btn btn-outline-secondary">
                Kembali
            </a>
        @else
            <button type="submit" class="mt-3 btn btn-primary text-white">
                Masuk
            </button>
        @endif
    </form>

    <div class="mt-5 card shadow-sm rounded-3 border-0 p-4">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="fw-bold">
                Daftar Rental
            </h2>

            <form action="{{ route('rentals.index') }}" method="GET">
                <div class="d-flex gap-2 align-items-center">
                    <input class="form-control" type="search" name="search" value="{{ request('search') }}"
                        placeholder="cari nama pelanggan..." />

                    <button type="submit" class="btn btn-primary text-white">
                        Cari
                    </button>

                    @if (request('search'))
                        <a href="{{ route('rentals.index') }}" class="btn btn-outline-secondary">
                            Reset
                        </a>
                    @endif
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
                            Status
                        </th>
                        <th class="text-center">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rentals as $rental)
                        <tr>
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
                                {{ $rental->quantity }}
                            </td>
                            <td>
                                {{ $rental->duration_days }} hari
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($rental->rental_date)->format('d F Y') }}
                            </td>
                            <td>
                                <span
                                    class="badge py-2 px-4 {{ $rental->status == 'dikembalikan' ? 'bg-success-subtle border-success-subtle text-success' : 'bg-primary-subtle border-primary-subtle text-primary' }}">{{ $rental->status }}</span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center align-items-center gap-2">
                                    @if (isset($rentalEdit))
                                        <a href="{{ route('rentals.edit', $rental->id) }}" class="btn btn-warning">
                                            Edit
                                        </a>
                                    @else
                                        @if ($rental->status == 'dikembalikan')
                                            <a href="{{ route('rentals.cetak', $rental->id) }}"
                                                class="btn btn-primary text-white">
                                                Cetak
                                            </a>
                                        @else
                                            <a href="{{ route('rentals.cetak', $rental->id) }}"
                                                class="btn btn-primary text-white">
                                                Cetak
                                            </a>
                                            <a href="{{ route('rentals.edit', $rental->id) }}" class="btn btn-warning">
                                                Edit
                                            </a>
                                            <form action="{{ route('rentals.return', $rental->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')

                                                <button type="submit" class="btn btn-success text-white">
                                                    Kembalikan
                                                </button>
                                            </form>
                                            <form action="{{ route('rentals.destroy', $rental->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger text-white">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                </div>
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

        <div class="mt-3">
            {{ $rentals->links() }}
        </div>
    </div>

    <script>
        const item = document.querySelector('#item_id');
        const qty = document.querySelector('#quantity');
        const duration = document.querySelector('#duration_days');
        const total = document.querySelector('#total');

        function calculate() {
            if (!item || !qty || !duration || !total) return;

            const price = Number(item.selectedOptions[0]?.dataset.price || 0);
            const q = Math.max(0, Number(qty.value) || 0);
            const d = Math.max(0, Number(duration.value) || 0);

            total.textContent = 'Rp ' + (price * q * d).toLocaleString('id-ID');
        }

        item?.addEventListener('change', calculate);
        qty?.addEventListener('input', calculate);
        duration?.addEventListener('input', calculate);

        calculate();
    </script>
@endsection
