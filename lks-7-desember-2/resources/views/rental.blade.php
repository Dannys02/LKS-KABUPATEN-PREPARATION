@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center">
        <h2>Manajemen rental</h2>
        <a href="{{ route('rentals.report') }}" class="btn btn-primary">
            Lihat laporan
        </a>
    </div>

    <div class="">
        <form action="{{ isset($rentalEdit) ? route('rentals.update', $rentalEdit->id) : route('rentals.store') }}"
            method="POST" enctype="multipart/form-data">
            @csrf

            @isset($rentalEdit)
                @method('PUT')
            @endisset

            <div class="form-group mb-3">
                <label class="form-label" for="item_id">Pilih item:</label>
                <select id="item_id" class="form-control" name="item_id">
                    <option value="">-- Pilih item --</option>

                    @foreach ($items as $item)
                        <option value="{{ $item->id }}" data-price="{{ $item->price_per_day }}"
                            {{ old('item_id', $rentalEdit->item_id ?? '') == $item->id ? 'selected' : '' }}>
                            {{ $item->name }} - (Rp {{ $item->price_per_day }}/hari)</option>
                    @endforeach
                </select>
                @error('item_id')
                    <span class="text-danger">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label class="form-label" for="customer_phone">Nama pelanggan:</label>
                <input type="text" class="form-control" name="customer_name"
                    value="{{ old('customer_name', $rentalEdit->customer_name ?? '') }}" />
                @error('customer_name')
                    <span class="text-danger">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label class="form-label" for="customer_phone">No HP:</label>
                <input type="text" class="form-control" name="customer_phone"
                    value="{{ old('customer_phone', $rentalEdit->customer_phone ?? '') }}" />
                @error('customer_phone')
                    <span class="text-danger">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label class="form-label" for="quantity">Jumlah:</label>
                <input id="quantity" type="number" min="1" class="form-control" name="quantity"
                    value="{{ old('quantity', $rentalEdit->quantity ?? '') }}" />
                @error('quantity')
                    <span class="text-danger">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label class="form-label" for="rental_date">Tanggal pinjam:</label>
                <input id="rental_date" type="date" class="form-control" name="rental_date"
                    value="{{ old('rental_date', \Carbon\Carbon::parse($rentalEdit->rental_date ?? null)->format('Y-m-d') ?? '') }}" />
                @error('rental_date')
                    <span class="text-danger">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label class="form-label" for="return_date">Tanggal dikembalikan:</label>
                <input id="return_date" type="date" class="form-control" name="return_date"
                    value="{{ old('return_date', \Carbon\Carbon::parse($rentalEdit->return_date ?? null)->format('Y-m-d') ?? '') }}" />
                @error('return_date')
                    <span class="text-danger">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <div class="alert alert-primary">
                Estimasi total:
                <strong id="total">0</strong>
            </div>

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
        </form>
    </div>

    <div class="mt-4 card shadow-sm border-0 rounded-3">
        <div class="p-3 d-flex justify-content-between align-items-center">
            <h2 class="fw-bold">Daftar transaksi</h2>

            <form action="{{ route('rentals.index') }}" method="GET">
                <div class="d-flex align-items-center gap-2">
                    <select class="form-control" name="status">
                        <option value="">Semua status</option>
                        <option value="disewa" {{ request('status') == 'disewa' ? 'selected' : '' }}>Disewa</option>
                        <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                    </select>
                    <input class="form-control" type="search" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama transaksi..." />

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

        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama pelanggan</th>
                        <th>Item dipinjam</th>
                        <th>jumlah</th>
                        <th>Tanggal pinjam</th>
                        <th>Tanggal kembali</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($rentals as $rental)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $rental->customer_name }}</td>
                            <td>{{ $rental->item?->name }}</td>
                            <td>{{ $rental->quantity }}</td>
                            <td>{{ Carbon\Carbon::parse($rental->rental_date)->format('d F Y') }}</td>
                            <td>{{ Carbon\Carbon::parse($rental->return_date)->format('d F Y') }}</td>
                            <td>
                                <div class="d-flex align-rentals-center justify-content-center gap-2">

                                    <a href="{{ route('rentals.cetak', $rental->id) }}" class="btn btn-primary">
                                        Cetak
                                    </a>
                                    @if ($rental->status !== 'dikembalikan')
                                        <a href="{{ route('rentals.edit', $rental->id) }}" class="btn btn-warning">
                                            Edit
                                        </a>
                                    @endif
                                    @if ($rental->status == 'disewa')
                                        <form style="margin: 0;" action="{{ route('rentals.return', $rental->id) }}"
                                            method="POST">
                                            @csrf
                                            @method('PUT')

                                            <button type="submit" class="btn btn-success">
                                                Kembalikan
                                            </button>
                                        </form>
                                    @endif
                                    @if (!isset($rentalEdit))
                                        @if ($rental->status !== 'dikembalikan')
                                            <form style="margin: 0;" action="{{ route('rentals.destroy', $rental->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger">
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
                            <td class="text-center" colspan="7">Tidak ada data atau tidak ditemukan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <script>
        // HARUS DIPAHAMI
        const item = document.querySelector('#item_id');
        const qty = document.querySelector('#quantity');
        const rentalDate = document.querySelector('#rental_date');
        const returnDate = document.querySelector('#return_date');
        const total = document.querySelector('#total');

        function calculate() {
            const price = Number(item.selectedOptions[0]?.dataset.price || 0);
            const q = Math.max(0, Number(qty.value) || 0);
            const duration = rentalDate.value && returnDate.value ?
                Math.max(0, (new Date(returnDate.value) - new Date(rentalDate.value)) / 86400000) + 1 : 0;

            total.textContent = "Rp " + (price * q * duration).toLocaleString('id-ID');
        }

        item?.addEventListener('change', calculate);
        qty?.addEventListener('input', calculate);
        [rentalDate, returnDate].forEach(el => el?.addEventListener('change', calculate));

        calculate();
    </script>
@endsection
