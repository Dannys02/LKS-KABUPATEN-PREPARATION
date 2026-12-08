@extends('layouts.app')
@section('content')
    @if (!isset($itemShow))
        <h2 class="fw-bold mb-3">Manajemen Item</h2>

        <form action="{{ isset($itemEdit) ? route('items.update', $itemEdit->id) : route('items.store') }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            @isset($itemEdit)
                @method('PUT')
            @endisset

            <div class="d-flex flex-column gap-3">
                <div class="form-group">
                    <label class="form-label">Pilih gambar:</label>
                    <input class="form-control" type="file" name="image"
                        value="{{ old('image', $itemEdit->image ?? '') }}" />
                    @error('image')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Nama kategori:</label>
                    <select class="form-control" name="category_id">
                        <option value="">-- Pilih kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $itemEdit->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Nama item:</label>
                    <input class="form-control" type="text" name="name" placeholder="Masukan nama item"
                        value="{{ old('name', $itemEdit->name ?? '') }}" />
                    @error('name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Harga/hari:</label>
                    <input class="form-control" type="number" name="price_per_day" placeholder="Contoh: 10000"
                        value="{{ old('price_per_day', $itemEdit->price_per_day ?? '') }}" />
                    @error('price_per_day')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Stok:</label>
                    <input class="form-control" type="number" name="stock" placeholder="Contoh: 10000"
                        value="{{ old('stock', $itemEdit->stock ?? '') }}" />
                    @error('stock')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi:</label>
                    <textarea class="form-control" type="text" name="description" placeholder="Tulis deskripsi">{{ old('description', $itemEdit->description ?? '') }}</textarea>
                    @error('description')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="mt-3">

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
            </div>


        </form>

        <div class="mt-5 shadow-sm rounded-3 border-0 p-4">
            <div class="mb-3 d-flex align-items-center justify-content-between">
                <h2 class="fw-bold">
                    Daftar Item
                </h2>

                <form class="d-flex align-items-center gap-2" action="{{ route('items.index') }}" method="GET">
                    <input class="form-control" type="text" name="search" placeholder="Cari nama item..."
                        value="{{ request('search') }}" />

                    <button type="submit" class="btn btn-primary text-white">
                        Cari
                    </button>

                    @if (request('search'))
                        <a href="{{ route('items.index') }}" type="submit" class="btn btn-outline-secondary">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Harga/hari</th>
                            <th>Stok</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $item)
                            <tr>
                                <td>{{ $items->firstItem() + $loop->index }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->category?->name }}</td>
                                <td>Rp {{ number_format($item->price_per_day, 0, ',', '.') }}</td>
                                <td>{{ $item->stock }}</td>
                                <td>
                                    <div class="d-flex align-items-center justify-content-center gap-2">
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
                                <td colspan="6" class="text-center">Data tidak ada atau tidak ditemukan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-3">
                    {{ $items->links() }}
                </div>
            </div>
        </div>
    @else
        <h2 class="fw-bold mb-">Detail kategori</h2>
        <div class="flex flex-column gap-4 card shadow-sm p-4 border-0 rounded-3">
            <div class="mb-3 rounded-3" style="height: 240px; width: 240px;">
                <h4 class="fw-bold">Gambar:</h4>
                <img src="{{ asset('storage/' . $itemShow->image) }}" class="rounded-3 h-100 w-100 object-fit-cover" />
            </div>

            <div class="mb-3">
                <h4 class="fw-bold">Nama kategori:</h4>
                <span class="">{{ $itemShow->name }}</span>
            </div>

            <div>
                <h4 class="fw-bold">Deskripsi:</h4>
                <span class="text-muted">{{ $itemShow->description }}</span>
            </div>
        </div>

        <a href="{{ route('items.index') }}" class="mt-3 btn btn-outline-secondary">
            Kembali
        </a>
    @endif
@endsection
