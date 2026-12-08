@extends('layouts.app')
@section('content')
    <div class="d-flex justify-content-between align-items-center">
        <h2 class="fw-bold mb-3">Manajemen Rental</h2>

        <a href="{{ route('rentals.report') }}" class="btn btn-primary">
            Cetak Laporan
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
                <label class="form-label">Nama item:</label>
                <select id="item_id" class="form-control" name="item_id">
                    <option value="">-- Pilih item --</option>
                    @foreach ($items as $item)
                        <option value="{{ $item->id }}" data-price="{{ $item->price_per_day }}"
                            {{ old('item_id', $rentalEdit->item_id ?? '') == $item->id ? 'selected' : '' }}>
                            {{ $item->name }} - (Rp {{ number_format($item->price_per_day, 0, ',', '.') }}/hari) - Stok tersisa: {{ $item->stock }}
                        </option>
                    @endforeach
                </select>
                @error('item_id')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Nama pelanggan:</label>
                <input class="form-control" type="text" name="renter_name" placeholder="Masukan nama pelanggan"
                    value="{{ old('renter_name', $rentalEdit->renter_name ?? '') }}" />
                @error('renter_name')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Nomor HP pelanggan:</label>
                <input class="form-control" type="text" name="renter_phone" placeholder="Masukan nomor pelanggan"
                    value="{{ old('renter_phone', $rentalEdit->renter_phone ?? '') }}" />
                @error('renter_phone')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Jumlah:</label>
                <input id="quantity" class="form-control" min="1" type="number" name="quantity"
                    placeholder="Contoh: 10" value="{{ old('quantity', $rentalEdit->quantity ?? '') }}" />
                @error('quantity')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Durasi hari:</label>
                <input id="duration_days" class="form-control" type="number" name="duration_days" placeholder="Contoh: 1"
                    value="{{ old('duration_days', $rentalEdit->duration_days ?? '') }}" />
                @error('duration_days')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Tanggal pinjam:</label>
                <input class="form-control" type="date" name="rental_date"
                    value="{{ old('rental_date', Carbon\Carbon::parse($rentalEdit->rental_date ?? '')->format('Y-m-d') ?? null) }}" />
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

        <div class="mt-3">

            @if (isset($rentalEdit))
                <button type="submit" class="btn btn-warning">
                    Edit
                </button>
                <a href="{{ route('rentals.index') }}" class="btn btn-outline-secondary">
                    Kembali
                </a>
            @else
                <button type="submit" class="btn btn-primary text-white">
                    Tambah
                </button>
            @endif
        </div>


    </form>

    <div class="mt-5 shadow-sm rounded-3 border-0 p-4">
        <div class="mb-3 d-flex align-items-center justify-content-between">
            <h2 class="fw-bold">
                Daftar Rental
            </h2>

            <form class="d-flex align-items-center gap-2" action="{{ route('rentals.index') }}" method="GET">
                <input class="form-control" type="text" name="search" placeholder="Cari nama pelanggan..."
                    value="{{ request('search') }}" />

                <button type="submit" class="btn btn-primary text-white">
                    Cari
                </button>

                @if (request('search'))
                    <a href="{{ route('rentals.index') }}" type="submit" class="btn btn-outline-secondary">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Kode transaksi</th>
                        <th>Nama Pelanggan</th>
                        <th>No HP</th>
                        <th>Item</th>
                        <th>Jumlah</th>
                        <th>Tanggal pinjam</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rentals as $rental)
                        <tr>
                            <td class="fw-bold">{{ $rental->rental_code }}</td>
                            <td>{{ $rental->renter_name }}</td>
                            <td>{{ $rental->renter_phone }}</td>
                            <td>{{ $rental->item?->name }}</td>
                            <td>{{ $rental->quantity }}</td>
                            <td>{{ Carbon\Carbon::parse($rental->rental_date)->format('d F Y') }}</td>
                            <td>
                                <div class="d-flex align-rentals-center justify-content-center gap-2">
                                    @if ($rental->status == 'dikembalikan')
                                        <a href="{{ route('rentals.cetak', $rental->id) }}"
                                            class="btn btn-primary text-white">
                                            Cetak
                                        </a>
                                        <form action="{{ route('rentals.return', $rental->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')

                                                <button type="submit" class="btn btn-success text-white">
                                                    Kembalikan
                                                </button>
                                            </form>
                                    @else
                                        @if (isset($rentalEdit))
                                            <a href="{{ route('rentals.edit', $rental->id) }}" class="btn btn-warning">
                                                Edit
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
                            <td colspan="7" class="text-center">Data tidak ada atau tidak drentalukan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $rentals->links() }}
            </div>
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

            total.textContent = "Rp " + (price * q * d).toLocaleString('id-ID');
        }

        item?.addEventListener('change', calculate);
        qty?.addEventListener('input', calculate);
        duration?.addEventListener('input', calculate);

        calculate();
    </script>
@endsection
