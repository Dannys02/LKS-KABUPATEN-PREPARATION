@extends('layouts.app')
@section('content')
    @if (!isset($rentalShow))
        <form action="{{ isset($rentalEdit) ? route('rentals.update', $rentalEdit->id) : route('rentals.store') }}"
            method="POST" enctype="multipart/form-data">
            @csrf

            @isset($rentalEdit)
                @method('PUT')
            @endisset

            <div>

                <div class="mb-3">
                    <label class="form-label" for="item_id">Item produk:</label>
                    <select class="form-control" name="item_id" id="item_id" class="mb-3">
                        <option value="">-- Pilih Item --</option>
                        @foreach ($items as $i)
                            <option value="{{ $i->id }}"
                                {{ old('item_id', $rentalEdit->item_id ?? '') == $i->id ? 'selected' : '' }}>
                                {{ $i->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('item_id')
                        <span style="color: red; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="renter_name">Nama pelanggan:</label>
                    <input class="form-control" type="text" name="renter_name"
                        value="{{ old('renter_name', $rentalEdit->renter_name ?? '') }}" class="form-input"
                        placeholder="Contoh: Baju Perak" />
                    @error('renter_name')
                        <span style="color: red; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="renter_phone">Nomor HP:</label>
                    <input class="form-control" type="number" name="renter_phone"
                        value="{{ old('renter_phone', $rentalEdit->renter_phone ?? '') }}" class="form-input"
                        placeholder="Contoh: 10000" />
                    @error('renter_phone')
                        <span style="color: red; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="quantity">Jumlah barang/produk:</label>
                    <input class="form-control" type="number" name="quantity"
                        value="{{ old('quantity', $rentalEdit->quantity ?? '') }}" class="form-input"
                        placeholder="Contoh: 1" />
                    @error('quantity')
                        <span style="color: red; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="duration_days">Durasi peminjaman:</label>
                    <input class="form-control" type="number" name="duration_days"
                        value="{{ old('duration_days', $rentalEdit->duration_days ?? '') }}" class="form-input"
                        placeholder="Contoh: 1" />
                    @error('duration_days')
                        <span style="color: red; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="rental_date">Durasi peminjaman:</label>
                    <input class="form-control" type="date" name="rental_date"
                        value="{{ old('rental_date', $rentalEdit->rental_date ?? '') }}" class="form-input"
                        placeholder="Contoh: 1" />
                    @error('rental_date')
                        <span style="color: red; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>

                @if (isset($rentalEdit))
                    <div>
                        <button type="submit" class="btn btn-warning ">
                            Perbarui
                        </button>

                        <a href="{{ route('rentals.index') }}" style="background: gray;" class="btn btn-secondary">
                            Kembali
                        </a>
                    </div>
                @else
                    <button type="submit" class="btn btn-primary text-white">
                        Masuk
                    </button>
                @endif

            </div>
        </form>

        <div class="mt-5 card shadow-sm border-0 overflow-hidden">
            <div class="p-4 d-flex justify-content-between">
                <h4>Daftar transaksi rental</h4>

                <form action="{{ route('rentals.index') }}" method="GET">
                    <div style="display: flex; gap: 10px;">
                        <input class="form-control" class="form-input" type="text" name="search"
                            value="{{ request('search') }}" placeholder="Cari rental..." />

                        <button class="btn btn-primary" type="submit">
                            Cari
                        </button>

                        @if (request('search'))
                            <a href="{{ route('rentals.index') }}" class="btn btn-secondary" type="submit">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle text-nowrap">
                    <thead>
                        <tr>
                            <th>Kode transaksi</th>
                            <th>Nama pelanggan</th>
                            <th>Barang yang dipinjam</th>
                            <th>Tanggal meminjam</th>
                            <th>Durasi pinjam</th>
                            <th>berjumlah</th>
                            <th>total harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rentals as $r)
                            <tr>
                                <td>{{ $r->rental_code }}</td>
                                <td>{{ $r->renter_name }}</td>
                                <td>{{ $r->item?->name }}</td>
                                <td>{{ $r->rental_date->translatedFormat('d F Y') }}</td>
                                <td>{{ $r->duration_days }} hari</td>
                                <td>{{ $r->quantity }}</td>
                                <td>{{ Number::currency($r->total_price, precision: 0) }}</td>
                                <td>
                                    @php
                                        $dueDate = \Carbon\Carbon::parse($r->rental_date)->addDays($r->duration_days);
                                        $late = $r->status->value == 'disewa' && now()->startOfDay()->gt($dueDate);
                                    @endphp
                                    @if ($late)
                                        <span
                                            class="badge bg-danger-subtle text-danger border border-danger-subtle py-2 px-4">
                                            terlambat
                                        </span>
                                    @else
                                        <span class="{{ $r->status->badgeClass() }}">
                                            {{ $r->status->label() }}
                                        </span>
                                    @endif
                                </td>
                                <td class="d-flex justify-content-center align-items-center gap-4">
                                    <form action="{{ route('rentals.return', $r->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <button class="btn btn-warning" type="submit" class="btn">
                                            Kembalikan
                                        </button>
                                    </form>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td style="text-align: center" colspan="8">
                                    Data tidak ada atau tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        </div>
    @else
        {{-- <div style="height: 220px; width: 360px;">
            <img src="{{ asset('storage/' . $rentalShow->image) }}" style="height: 100%; width: 100%; object-fit: cover;" />
        </div>

        <a href="{{ route('rentals.index') }}" class="btn">
            Kembali
        </a> --}}
    @endif
@endsection
