@extends('layouts.app')
</style>
@section('content')
    <div class="mt-3">
        <div class="">
            @if (isset($rentalEdit))
                <h4 class="fw-bold">Edit rental</h4>
            @else
                <h4 class="fw-bold">Tambahkan rental</h4>
            @endif

            <form action="{{ isset($rentalEdit) ? route('rentals.update', $rentalEdit->id) : route('rentals.store') }}"
                method="POST">
                @csrf

                @isset($rentalEdit)
                    @method('PUT')
                @endisset

                <div class="card shadow-sm border border-0 p-4 mb-3">

                    <div class="form-group mb-3">
                        <label class="form-label" for="item_id">Produk:</label>
                        <select class="form-control" name="item_id">
                            <option value="">-- Pilih produk --</option>
                            @foreach ($items as $item)
                                <option value="{{ $item->id }}" data-price="{{ $item->price_per_day }}"
                                    {{ old('item_id', $rentalEdit->item_id ?? '') == $item->id ? 'selected' : '' }}>
                                    {{ $item->name }} - (Rp {{ number_format($item->price_per_day, 0, ',', '.') }} / hari)</option>
                            @endforeach
                        </select>
                        @error('item_id')
                            <span class="text-danger fs-6">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label" for="">Nama pelanggan:</label>
                        <input class="form-control" type="text" name="renter_name"
                            value="{{ old('renter_name', $rentalEdit->renter_name ?? '') }}"
                            placeholder="Contoh: David gadjet" />
                        @error('renter_name')
                            <span class="text-danger fs-6">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label" for="">No pelanggan:</label>
                        <input class="form-control" type="text" name="renter_phone"
                            value="{{ old('renter_phone', $rentalEdit->renter_phone ?? '') }}"
                            placeholder="Contoh: 085645837298" />
                        @error('renter_phone')
                            <span class="text-danger fs-6">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label" for="">Jumlah produk:</label>
                        <input id="quantity" class="form-control" type="number" name="quantity"
                            value="{{ old('quantity', $rentalEdit->quantity ?? '') }}" placeholder="Contoh: 10" />
                        @error('quantity')
                            <span class="text-danger fs-6">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label" for="">Durasi hari peminjaman:</label>
                        <input id="duration_days" class="form-control" type="number" name="duration_days"
                            value="{{ old('duration_days', $rentalEdit->duration_days ?? '') }}" placeholder="Contoh: 4" />
                        @error('duration_days')
                            <span class="text-danger fs-6">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label" for="">Tanggal pinjam:</label>
                        <input class="form-control" type="date" name="rental_date"
                            value="{{ old('rental_date', $rentalEdit->rental_date ?? '') }}" />
                        @error('rental_date')
                            <span class="text-danger fs-6">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="alert alert-primary">
                        Estimasi total:
                        <strong id="total">Rp 0</strong>
                    </div>
                </div>

                @if (isset($rentalEdit))
                    <button type="submit" class="btn btn-warning">
                        Perbarui
                    </button>

                    <a href="{{ route('rentals.index') }}" type="submit" class="btn btn-secondary">
                        kembali
                    </a>
                @else
                    <button type="submit" class="btn btn-primary text-white">
                        Tambahkan
                    </button>
                @endif
            </form>
        </div>

        <div class="mt-5 card shadow-sm border border-0 rounded rounded-3">
            <div class="d-flex justify-content-between align-items-center ">
                <h4>Daftar transaksi rental</h4>
                <form action="{{ route('rentals.index') }}" method="GET">
                    <div class="d-flex gap-2 align-items-center">
                        <div class="form-group">
                            <input class="form-control" type="text" name="search" value="{{ request('search') }}"
                                placeholder="Cari transaksi rental..." />
                        </div>

                        <button type="submit" class="btn btn-primary text-white">
                            cari
                        </button>

                        @if (request('search'))
                            <a href="{{ route('rentals.index') }}" class="btn btn-secondary text-white">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Kode transaksi</th>
                            <th>Nama pelanggan</th>
                            <th>Produk</th>
                            <th>Total harga</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rentals as $rental)
                            <tr>
                                <td>{{ $rental->rental_code }}</td>
                                <td>{{ $rental->renter_name }}</td>
                                <td>{{ $rental->item?->name }}</td>
                                <td>Rp {{ number_format($rental->total_price, 0, ',', '.') }}</td>
                                <td class="d-flex justify-content-center align-items-center gap-2">
                                    @if (isset($rentalEdit))
                                        <a href="{{ route('rentals.edit', $rental->id) }}" class="btn btn-warning">
                                            Edit
                                        </a>
                                    @else
                                        <a href="{{ route('rentals.show', $rental->id) }}"
                                            class="btn btn-primary text-white">
                                            Cetak
                                        </a>

                                        @if ($rental->status == 'disewa')
                                            <a href="{{ route('rentals.edit', $rental->id) }}" class="btn btn-warning">
                                                Edit
                                            </a>

                                            <form style="margin: 0;" action="{{ route('rentals.return', $rental->id) }}"
                                                method="POST">
                                                @csrf

                                                <button type="submit" class="btn btn-success d-inline-block">
                                                    Kembalikan
                                                </button>
                                            </form>
                                        @else
                                            <button class="btn btn-secondary disabled">
                                                Sudah dikembalikan
                                            </button>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    Tidak ada data atau tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // HARUS DIPAHAMI
        const item = document.querySelector('[name=item_id]');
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
