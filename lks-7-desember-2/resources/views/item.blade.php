@extends('layouts.app')

@section('content')
<style>
    .kembali {
        width: fit-content;
    }
</style>
    @if (!isset($itemShow))
        <h2>Manajemen item</h2>
        <div class="">
            <form action="{{ isset($itemEdit) ? route('items.update', $itemEdit->id) : route('items.store') }}" method="POST"
                enctype="multipart/form-data">
                @csrf

                @isset($itemEdit)
                    @method('PUT')
                @endisset

                <div class="form-group mb-3">
                    <label class="form-label" for="name">Pilih gambar:</label>
                    <input type="file" class="form-control" name="image"
                        value="{{ old('image', $itemEdit->image ?? '') }}" />
                    @error('image')
                        <span class="text-danger">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="form-label" for="name">Pilih kategori:</label>
                    <select class="form-control" name="category_id">
                        <option value="">-- Pilih kategori --</option>

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $itemEdit->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('name')
                        <span class="text-danger">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="form-label" for="name">Nama item:</label>
                    <input type="text" class="form-control" name="name"
                        value="{{ old('name', $itemEdit->name ?? '') }}" />
                    @error('name')
                        <span class="text-danger">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="form-label" for="price_per_day">Harga per hari:</label>
                    <input type="number" class="form-control" name="price_per_day"
                        value="{{ old('price_per_day', $itemEdit->price_per_day ?? '') }}" />
                    @error('price_per_day')
                        <span class="text-danger">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="form-label" for="stock">Stok:</label>
                    <input type="text" class="form-control" name="stock"
                        value="{{ old('stock', $itemEdit->stock ?? '') }}" />
                    @error('stock')
                        <span class="text-danger">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="form-label" for="stock">Deskripsi:</label>
                    <textarea rows="6" class="form-control" name="description">{{ old('stock', $itemEdit->description ?? '') }}</textarea>
                    @error('description')
                        <span class="text-danger">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                @if (isset($itemEdit))
                    <button type="submit" class="btn btn-warning">
                        Edit
                    </button>
                    <a href="{{ route('items.index') }}" class="btn btn-outline-secondary">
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
                <h2 class="fw-bold">Daftar item</h2>

                <form action="{{ route('items.index') }}" method="GET">
                    <div class="d-flex align-items-center gap-2">
                        <input class="form-control" type="search" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama item..." />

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

            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama item</th>
                            <th>Kategori</th>
                            <th>jumlah stok</th>
                            <th>harga / hari</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($items as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->category?->name }}</td>
                                <td>{{ $item->stock }}</td>
                                <td>{{ $item->price_per_day }}</td>
                                <td>
                                    <div class="d-flex align-items-center justify-content-center gap-2">

                                        <a href="{{ route('items.show', $item->id) }}" class="btn btn-primary">
                                            Detail
                                        </a>
                                        <a href="{{ route('items.edit', $item->id) }}" class="btn btn-warning">
                                            Edit
                                        </a>
                                        @if (!isset($itemEdit))
                                            <form style="margin: 0;" action="{{ route('items.destroy', $item->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-center" colspan="6">Tidak ada data atau tidak ditemukan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="w-100 rounded-5 overflow-hidden shadow-sm border-0">
            <div class="d-flex">
                <div>
                    <img class="object-fit-cover" src="{{ asset('storage/' . $itemShow->image) }}" />
                </div>

                <div class="flex-grow-1 d-flex flex-column p-4">
                    <div class="d-flex justify-content-between">
                        <h2 class="text-primary fw-bold">{{ $itemShow->name }}</h2>
                        <span class="fs-4 badge text-primary py-2 px-4">
                            Stok: {{ $itemShow->stock }}
                        </span>
                    </div>

                    <div>
                        <p class="text-muted">{{ $itemShow->description }}</p>
                    </div>

                    <div>
                        <h4 class="fw-bold">{{ $itemShow->price_per_day }} / hari</h4>
                    </div>

                    <a href="{{ route('items.index') }}" class="kembali mt-auto btn btn-outline-secondary">
                        Kembali
                    </a>

                </div>
            </div>
        </div>
    @endif
@endsection
