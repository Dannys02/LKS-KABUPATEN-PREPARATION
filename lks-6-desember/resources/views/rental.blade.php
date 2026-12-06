@extends('layouts.app')
@section('content')
    @if (!isset($rentalShow))
        <h2>Manajemen Transaksi rental</h2>
        <form action="{{ isset($rentalEdit) ? route('rentals.update', $rentalEdit->id) : route('rentals.store') }}"
            method="POST" enctype="multipart/form-data">
            @csrf

            @isset($rentalEdit)
                @method('PUT')
            @endisset

            <div class="d-flex flex-column gap-2">
                <div class="form-group">
                    <label class="form-label" for="equipment_id">Pilih peralatan:</label>
                    <select class="form-control" id="equipment_id" name="equipment_id">
                        <option value="">-- Pilih peralatan --</option>
                        @foreach ($equipments as $equipment)
                            <option value="{{ $equipment->id }}" data-price="{{ $equipment->price_per_day }}"
                                {{ old('equipment_id', $rentalEdit->equipment_id ?? '') == $equipment->id ? 'selected' : '' }}>
                                {{ $equipment->name }} - (Rp {{ number_format($equipment->price_per_day, 0, ',', '.') }} /
                                hari)
                            </option>
                        @endforeach
                    </select>
                    @error('equipment_id')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="customer_name">Nama pelanggan:</label>
                    <input class="form-control" type="text" name="customer_name" placeholder="nama pelanggan"
                        value="{{ old('customer_name', $rentalEdit->customer_name ?? '') }}" />
                    @error('customer_name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="customer_phone">No HP:</label>
                    <input class="form-control" type="text" name="customer_phone" placeholder="nomor telepon"
                        value="{{ old('customer_phone', $rentalEdit->customer_phone ?? '') }}" />
                    @error('customer_phone')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="quantity">Jumlah:</label>
                    <input id="quantity" class="form-control" type="number" name="quantity" placeholder="contoh: 4"
                        value="{{ old('quantity', $rentalEdit->quantity ?? 1) }}" />
                    @error('quantity')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="rental_date">Tanggal dipinjam:</label>
                    <input id="rental_date" class="form-control" type="date" name="rental_date"
                        value="{{ old('rental_date', \Carbon\Carbon::parse($rentalEdit->rental_date ?? null)->format('Y-m-d') ?? null) }}" />
                    @error('rental_date')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="return_date">Tanggal dikembalikan:</label>
                    <input id="return_date" class="form-control" type="date" name="return_date"
                        value="{{ old('return_date', \Carbon\Carbon::parse($rentalEdit->return_date ?? null)->format('Y-m-d') ?? null) }}" />
                    @error('return_date')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mt-3 alert alert-primary">
                    Estimasi harga:
                    <strong id="total">
                        Rp 0
                    </strong>
                </div>

                <div class="d-flex align-items-center gap-2">
                    @if (isset($rentalEdit))
                        <button type="submit" class="mt-3 btn btn-warning">
                            Edit
                        </button>

                        <a href="{{ route('rentals.index') }}" type="submit" class="mt-3 btn btn-secondary text-white">
                            Kembali
                        </a>
                    @else
                        <button type="submit" class="mt-3 btn btn-primary text-white">
                            Tambahkan
                        </button>
                    @endif
                </div>
            </div>
        </form>

        <div class="mt-5 card shadow-sm border-0 rounded-3 ">
            <div class="">

            </div>

            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle">
                    <thead class="table-light ">
                        <tr>
                            <th class="text-nowrap">No</th>
                            <th class="text-nowrap">Nama pelanggan</th>
                            <th class="text-nowrap">No HP</th>
                            <th class="text-nowrap">peralatan</th>
                            <th class="text-nowrap">jumlah</th>
                            <th class="text-nowrap">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="table-light">
                        @forelse ($rentals as $rental)
                            <tr>
                                <td class="text-nowrap">{{ $rental->rental_code }}</td>
                                <td class="text-nowrap">{{ $rental->customer_name }}</td>
                                <td class="text-nowrap">{{ $rental->customer_phone }}</td>
                                <td class="text-nowrap">{{ $rental->equipment?->name }}</td>
                                <td class="text-nowrap">{{ $rental->quantity }}</td>
                                <td class="text-nowrap">
                                    <span
                                        class="badge bg-primary-subtle border border-primary-subtle text-primary py-2 px-4">
                                        {{ $rental->status }}
                                    </span>
                                </td>
                                <td class="text-nowrap">
                                    <div class="d-flex align-items-center justify-content-center gap-2">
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

                                            <form style="margin: 0;" action="{{ route('rentals.return', $rental->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('PUT')

                                                <button type="submit" class="btn btn-success text-white">
                                                    Kembalikan
                                                </button>
                                            </form>

                                            <form style="margin: 0;" action="{{ route('rentals.destroy', $rental->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger text-white">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif

                                    </div>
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
    @else
        <h2>Detail Transaksi rental</h2>

        <img src="{{ asset('storage/' . $rentalShow->image) }}" />
        <p>{{ $rentalShow->name }}</p>
        <p>{{ $rentalShow->description }}</p>

        <a href="{{ route('rentals.index') }}" class="btn btn-secondary text-white">
            Kembali
        </a>
    @endif
    <script>
        // HARUS DIPAHAMI
        const equipment = document.querySelector('#equipment_id');
        const qty = document.querySelector('#quantity');
        const rentalDate = document.querySelector('#rental_date');
        const returnDate = document.querySelector('#return_date');
        const total = document.querySelector('#total');

        function calculate() {
            if (!equipment || !qty || !rentalDate || !returnDate || !total) return;

            const price = Number(equipment.selectedOptions[0]?.dataset.price || 0);
            const q = Math.max(0, Number(qty.value) || 0);
            const duration = rentalDate.value && returnDate.value ?
                Math.max(0, (new Date(returnDate.value) - new Date(rentalDate.value)) / 86400000) + 1 : 0;

            total.textContent = "Rp " + (price * q * duration).toLocaleString('id-ID');
        }

        equipment?.addEventListener('change', calculate);
        qty?.addEventListener('input', calculate);
        [rentalDate, returnDate].forEach(el => el?.addEventListener('change', calculate));

        calculate();
    </script>
@endsection
