@extends('layouts.app')
@section('content')
    @if (!isset($itemShow))
        <form action="{{ isset($itemEdit) ? route('items.update', $itemEdit->id) : route('items.store') }}" method="POST"
            enctype="multipart/form-data">
            @csrf

            @isset($itemEdit)
                @method('PUT')
            @endisset

            <div>
                <div class="mb-3">
                    <label class="form-label" for="name">Gambar:</label>
                    <input class="form-control" type="file" name="image" value="{{ old('image', $itemEdit->image ?? '') }}"
                        class="form-input" />
                    @error('image')
                        <span style="color: red; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="name">Nama:</label>
                    <input class="form-control" type="text" name="name"
                        value="{{ old('name', $itemEdit->name ?? '') }}" class="form-input"
                        placeholder="Contoh: Baju Perak" />
                    @error('name')
                        <span style="color: red; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="category_id">Kategori produk:</label>
                    <select class="form-control" name="category_id" id="category_id" class="form-group">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $c)
                            <option value="{{ $c->id }}"
                                {{ old('category_id', $itemEdit->category_id ?? '') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <span style="color: red; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="name">Harga per har:</label>
                    <input class="form-control" type="number" name="price_per_day"
                        value="{{ old('price_per_day', $itemEdit->price_per_day ?? '') }}" class="form-input"
                        placeholder="Contoh: 10000" />
                    @error('price_per_day')
                        <span style="color: red; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="name">Stok:</label>
                    <input class="form-control" type="number" name="stock"
                        value="{{ old('stock', $itemEdit->stock ?? '') }}" class="form-input" placeholder="Contoh: 1" />
                    @error('stock')
                        <span style="color: red; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>

                @if (isset($itemEdit))
                    <div>
                        <button type="submit" style="background: rgb(0, 140, 255);" class="btn">
                            Perbarui
                        </button>

                        <a href="{{ route('items.index') }}" style="background: gray;" class="btn">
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

        <div class="mt-5 card shadow-sm border-0 rounded rounded-md">
            <div class="p-4 d-flex justify-content-between">
                <h4>Daftar item produk</h4>

                <form action="{{ route('items.index') }}" method="GET">
                    <div style="display: flex; gap: 10px;">
                        <input class="form-control" class="form-input" type="text" name="search"
                            value="{{ request('search') }}" placeholder="Cari item produk..." />

                        <button class="btn btn-primary" type="submit">
                            Cari
                        </button>

                        @if (request('search'))
                            <a href="{{ route('items.index') }}" class="btn btn-secondary"
                                type="submit">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle ">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Harga per hari</th>
                            <th>Kategori</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $i)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $i->name }}</td>
                                <td>{{ Number::currency($i->price_per_day, precision: 0) }}</td>
                                <td>{{ $i->category?->name }}</td>
                                <td class="d-flex align-items-center justify-content-center gap-4">
                                    <a href="{{ route('items.edit', $i->id) }}" style="background: yellow; color: black;"
                                        class="btn">Edit</a>
                                    @if (!isset($itemEdit))
                                        <a href="{{ route('items.show', $i->id) }}" style="background: rgb(0, 140, 255);"
                                            class="btn">Detail</a>

                                        <form action="{{ route('items.destroy', $i->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="background: red" class="btn">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td style="text-align: center" colspan="5">
                                    Data tidak ada atau tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    @else
        <div style="height: 220px; width: 360px;">
            <img src="{{ asset('storage/' . $itemShow->image) }}" style="height: 100%; width: 100%; object-fit: cover;" />
        </div>

        <a href="{{ route('items.index') }}" style="background: rgb(0, 140, 255);" class="btn">
            Kembali
        </a>
    @endif
@endsection
