@extends('layouts.app')

@section('content')
    @if (!isset($itemShow))
        <h2 class="fw-bold mb-5">
            Manajemen Item
        </h2>

        <form action="{{ isset($itemEdit) ? route('items.update', $itemEdit->id) : route('items.store') }}" method="POST"
            enctype="multipart/form-data">
            @csrf

            @isset($itemEdit)
                @method('PUT')
            @endisset

            <div class="d-flex flex-column gap-3">
                <div class="form-group">
                    <label class="form-label" for="image">Pilih gambar:</label>
                    <input class="form-control" type="file" name="image"
                        value="{{ old('image', $categoryEdit->image ?? '') }}" />
                    @error('image')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="name">Pilih kategori:</label>
                    <select name="category_id" class="form-control">
                        <option value="">-- Pilih kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $itemEdit->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="name">Nama item:</label>
                    <input class="form-control" type="text" name="name"
                        value="{{ old('name', $itemEdit->name ?? '') }}" placeholder="Masukan nama item" />
                    @error('name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="price_per_day">Harga/hari:</label>
                    <input class="form-control" type="number" name="price_per_day"
                        value="{{ old('price_per_day', $itemEdit->price_per_day ?? '') }}" placeholder="Contoh: 12000" />
                    @error('price_per_day')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="stock">Stok:</label>
                    <input class="form-control" type="text" name="stock"
                        value="{{ old('stock', $itemEdit->stock ?? '') }}" placeholder="Contoh: 10" />
                    @error('stock')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>


            @if (isset($itemEdit))
                <button type="submit" class="mt-3 btn btn-warning">
                    Edit
                </button>
                <a href="{{ route('items.index') }}" class="mt-3 btn btn-outline-secondary">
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
                    Daftar Item
                </h2>

                <form action="{{ route('items.index') }}" method="GET">
                    <div class="d-flex gap-2 align-items-center">
                        <input class="form-control" type="search" name="search" value="{{ request('search') }}"
                            placeholder="cari nama item..." />

                        <button type="submit" class="btn btn-primary text-white">
                            Cari
                        </button>

                        @if (request('search'))
                            <a href="{{ route('items.index') }}" class="btn btn-outline-secondary">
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
                                Nama Item
                            </th>
                            <th>
                                Kategori
                            </th>
                            <th>
                                Harga/hari
                            </th>
                            <th>
                                Stok
                            </th>
                            <th class="text-center">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $item)
                            <tr>
                                <td>
                                    {{ $items->firstItem() + $loop->index }}
                                </td>
                                <td>
                                    {{ $item->name }}
                                </td>
                                <td>
                                    {{ $item->category?->name }}
                                </td>
                                <td>
                                    Rp {{ number_format($item->price_per_day, 0, ',', '.') }}
                                </td>
                                <td>
                                    {{ $item->stock }}
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center align-items-center gap-2">
                                        @if (isset($itemEdit))
                                            <a href="{{ route('items.edit', $item->id) }}" class="btn btn-warning">
                                                Edit
                                            </a>
                                        @else
                                            <a href="{{ route('items.show', $item->id) }}"
                                                class="btn btn-primary text-white">
                                                Detail
                                            </a>
                                            <a href="{{ route('items.edit', $item->id) }}" class="btn btn-warning">
                                                Edit
                                            </a>
                                            <form action="{{ route('items.destroy', $item->id) }}" method="POST">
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
                                <td colspan="6" class="text-center">
                                    Tidak ada data atau tidak ditemukan
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $items->links() }}
            </div>
        </div>
    @else
        <h2 class="fw-bold">
            Detail Item
        </h2>

        <div class="shadow-lg rounded-3 border-0 p-4 d-flex">
            <div class="overflow-hidden rounded-3" style="height: 240px;">
                <img src="{{ asset('storage/' . $itemShow->image) }}" class="object-fit-cover h-100 w-100" />
            </div>

            <div class="flex-grow-1 px-4">
                <div class="-100 d-flex justify-content-between align-items-center">
                    <h4 class="fw-bold text-primary">{{ $itemShow->name }}</h4>
                    <span class="badge bg-primary-subtle text-primary border-primary-subtle">Stok tersisa:
                        {{ $itemShow->stock }}</span>
                </div>

                <div class="mt-3">
                    <h4 class="fw-bold">Rp {{ number_format($itemShow->price_per_day, 0, ',', '.') }}/hari</h4>
                </div>
            </div>
        </div>

        <a href="{{ route('items.index') }}" class="mt-3 btn btn-outline-secondary">
            Kembali
        </a>
    @endif
@endsection
