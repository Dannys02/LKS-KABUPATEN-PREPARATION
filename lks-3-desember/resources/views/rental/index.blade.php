@extends('layouts.app')

@section('content')
    <div class="mb-5">
        <div class="mb-3 d-flex justify-content-between">
            <h2>Tambah rental</h2>

            <a class="btn btn-primary" href="{{ route('rentals.report') }}">Lihat laporan</a>
        </div>

        <form class="form-control"
            action="{{ isset($rental) ? route('rentals.update', $rental->id) : route('rentals.store') }}" method="POST">
            @csrf
            @isset($rental)
                @method('PUT')
            @endisset

            <div class="mb-3 mt-3">
                <label class="form-label" for="customer_name">Nama Pelanggan</label>
                <input class="form-control" type="text" name="customer_name"
                    value="{{ old('customer_name', $rental->customer_name ?? '') }}" placeholder="nama customer" />
                @error('customer_name')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="customer_name">Tanggal sewa</label>
                <input class="form-control" type="date" name="rental_date"
                    value="{{ old('rental_date', isset($rental) ? \Carbon\Carbon::parse($rental->rental_date)->format('Y-m-d') : '') }}" />
                @error('rental_date')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="customer_name">Tanggal dikembalikan</label>
                <input class="form-control" type="date" name="return_date"
                    value="{{ old('return_date', isset($rental) ? \Carbon\Carbon::parse($rental->return_date)->format('Y-m-d') : '') }}" />
                @error('return_date')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>


            @if (isset($rental))
                <button class="btn btn-primary mb-3" type="submit">Edit</button>
            @else
                <button class="btn btn-primary mb-3" type="submit">Tambah</button>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        {{-- search --}}
        <form action="{{ route('rentals.index') }}" method="GET">
            <div class="input-group mb-3 mt-3">
                <input class="form-control" type="search" name="search" value="{{ request('search') }}"
                    placeholder="Cari rental pelanggan..." />

                <button type="submit" class="btn btn-primary">
                    Cari
                </button>

                @if (request('search'))
                    <a href="{{ route('rentals.index') }}" class="btn btn-secondary">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <table class="table align-middle text-nowrap">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama customer</th>
                    <th>Tanggal sewa</th>
                    <th>Tanggal dikembalikan</th>
                    <th>Total harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rentals as $r)
                    <tr>
                        <td scope="row">{{ $loop->iteration }}</td>
                        <td>{{ $r->customer_name }}</td>
                        <td>{{ \Carbon\Carbon::parse($r->rental_date)->format('Y-m-d') }}</td>
                        <td>{{ \Carbon\Carbon::parse($r->return_date)->format('Y-m-d') }}</td>
                        <td>Rp {{ number_format($r->total_price, 0, ',', '.') }}</td>
                        <td>
                            <span
                                class="{{ $r->status->badgeClass() }}">
                                {{ $r->status->label() }}
                            </span>
                        </td>
                        <td class="d-flex gap-2">
                            <a class="btn btn-primary" href="{{ route('rentals.show', $r->id) }}">Detail</a>
                            <a class="btn btn-warning" href="{{ route('rentals.edit', $r->id) }}">Edit</a>
                            <form action="{{ route('rentals.destroy', $r->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">data sewa kosong.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
