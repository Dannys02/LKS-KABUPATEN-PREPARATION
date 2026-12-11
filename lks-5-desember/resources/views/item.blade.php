@extends('layouts.app')

@section('content')
    <div class="mt-3">
        @if (!isset($itemShow))
            <div class="">
                @if (isset($itemEdit))
                    <h4 class="fw-bold">Edit item</h4>
                @else
                    <h4 class="fw-bold">Tambahkan item</h4>
                @endif
                {{-- HARUS DIPAHAMI: enctype="multipart/form-data" --}}
                <form action="{{ isset($itemEdit) ? route('items.update', $itemEdit->id) : route('items.store') }}"
                    enctype="multipart/form-data" method="POST">
                    @csrf

                    @isset($itemEdit)
                        @method('PUT')
                    @endisset

                    <div class="card shadow-sm border border-0 p-4 mb-3">

                        <div class="form-group mb-3">
                            <label class="form-label" for="">Kategori item:</label>
                            <select class="form-control" name="category_id">
                                <option value="">-- Pilih kategori --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{-- HARUS DIPAHAMI --}}
                                        {{ old('category_id', $itemEdit->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <span class="text-danger fs-6">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label" for="">Nama item:</label>
                            <input class="form-control" type="text" name="name"
                                value="{{ old('name', $itemEdit->name ?? '') }}" placeholder="Contoh: Baju anak" />
                            @error('name')
                                <span class="text-danger fs-6">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label" for="">Harga item per hari:</label>
                            <input class="form-control" type="number" name="price_per_day"
                                value="{{ old('price_per_day', $itemEdit->price_per_day ?? '') }}"
                                placeholder="Contoh: 10000" />
                            @error('price_per_day')
                                <span class="text-danger fs-6">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label" for="">Stok:</label>
                            <input class="form-control" type="number" name="stock"
                                value="{{ old('stock', $itemEdit->stock ?? '') }}" placeholder="Contoh: 1" />
                            @error('stock')
                                <span class="text-danger fs-6">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label" for="">Pilih gambar:</label>
                            <input id="image" class="form-control" type="file" name="image"
                                value="{{ old('image', $itemEdit->image ?? '') }}" />
                            @error('image')
                                <span class="text-danger fs-6">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    @if (isset($itemEdit))
                        <button type="submit" class="btn btn-warning">
                            Perbarui
                        </button>

                        <a href="{{ route('items.index') }}" type="submit" class="btn btn-secondary">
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
                    <h4>Daftar item produk</h4>
                    <form action="{{ route('items.index') }}" method="GET">
                        <div class="d-flex gap-2 align-items-center">
                            <div class="form-group">
                                <input class="form-control" type="text" name="search" value="{{ request('search') }}"
                                    placeholder="Cari item produk..." />
                            </div>

                            <button type="submit" class="btn btn-primary text-white">
                                cari
                            </button>

                            @if (request('search'))
                                <a href="{{ route('items.index') }}" class="btn btn-secondary text-white">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>
                </div>

                <div class="table-responsive mt-3">
                    <table class="table table-hover table-striped align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama item</th>
                                <th>Kategori item</th>
                                <th>Harga per hari</th>
                                <th>Stok</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($items as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->category?->name }}</td>
                                    <td class="fw-bold">Rp {{ number_format($item->price_per_day, 0, ',', '.') }}</td>
                                    <td>{{ $item->stock }}</td>
                                    <td class="d-flex justify-content-center align-items-center gap-2">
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

                                            <form action="" method="POST">
                                                @csrf

                                                <button type="submit" class="btn btn-danger text-white">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        Tidak ada data atau tidak ditemukan.
                                    </td>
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
            <div class="mb-3 card shadow shadow-sm rounded rounded-3 border border-0 p-4 flex flex-column">
                <h4 class="fw-bold">Detail item</h4>

                <div class="">
                    <img src="{{ asset('storage/' . $itemShow->image) }}" class="" />
                </div>
                <div class="">
                    <h5 class="fw-bold">{{ $itemShow->name }}</h5>
                    <p class="text-muted text-justify">{{ $itemShow->price_per_days }}</p>
                </div>
            </div>

            <a href="{{ route('items.index') }}" class="btn btn-secondary text-white">
                Kembali
            </a>
        @endif
    </div>
@endsection
