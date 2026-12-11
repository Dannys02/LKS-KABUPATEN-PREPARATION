@extends('layouts.app')
<style>
    .img-product {
        height: 100%;
        width: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .img-product:hover {
        transform: scale(1.1);
    }
</style>
@section('content')
    <div class="d-flex flex-column gap-4">
        <div>
            <h2>Tambah produk</h2>
            <p>Masukan informasi produk rental baru</p>

            <form class="form-control"
                action="{{ isset($product) ? route('products.update', $product->id) : route('products.store') }}"
                method="POST" enctype="multipart/form-data">
                @csrf
                @isset($product)
                    @method('PUT')
                @endisset

                <div class="container mt-3">
                    <div class="row">
                        <div class="mb-3 col">
                            <label class="form-label" for="name">Pilih gambar</label>
                            <input class="form-control" type="file" name="image"
                                value="{{ old('image', $product->image ?? '') }}" />
                            @error('image')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3 col">
                            <label class="form-label" for="name">Nama Produk</label>
                            <input type="text" class="form-control" name="name"
                                value="{{ old('name', $product->name ?? '') }}" placeholder="nama produk" />
                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="mb-3 col">
                            <label class="form-label" for="name">Harga</label>
                            <input type="number" class="form-control" name="price"
                                value="{{ old('price', $product->price ?? '') }}" placeholder="Harga min: 0" />
                            @error('price')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3 col">
                            <label class="form-label" for="stock">Stok</label>
                            <input type="number" class="form-control" name="stock"
                                value="{{ old('stock', $product->stock ?? '') }}" placeholder=" Stok min: 0" />
                            @error('stock')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="stock">Deskripsi</label>
                        <textarea name="description" class="form-control" placeholder="Deskripsi produk">{{ old('description', $product->description ?? '') }}</textarea>
                        @error('description')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mt-3 mb-3">
                        @if (isset($product))
                            <button class="btn btn-primary" type="submit">Edit</button>
                        @else
                            <button class="btn btn-primary" type="submit">Tambah</button>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <div>
            <h2>Katalog produk</h2>

            {{-- search --}}
            <form action="{{ route('products.index') }}" method="GET">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari produk..."
                        value="{{ request('search') }}" />

                    <button type="submit" class="btn btn-primary">
                        Cari
                    </button>

                    @if (request('search'))
                        <a class="btn btn-secondary" href="{{ route('products.index') }}">Reset</a>
                    @endif
                </div>
            </form>

            <div class="mt-4 row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
                @forelse ($products as $p)
                    <div class="col">
                        <div class="d-flex flex-column h-100 border rounded-4 p-3">

                            <div
                                style="overflow: hidden; height: 200px; border: 1px solid rgb(180, 180, 247); border-radius: 20px;">
                                <img src="{{ asset('storage/' . $p->image) }}" class="img-product" />
                            </div>

                            <div class="pt-3 mb-3">
                                <h2 style="font-weight: bold; font-size: 22px;">{{ $p->name }}</h2>
                                <p style="font-size: 14px;" class="mb-2">Rp {{ number_format($p->price, 0, ',', '.') }} /
                                    hari</p>

                                <span
                                    class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-2">
                                    Stok {{ $p->stock }}
                                </span>
                            </div>

                            <div class="d-flex gap-2 align-items-start mt-auto">
                                <form action="{{ route('products.destroy', $p->id) }}" method="POST" class="m-0">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-white btn btn-danger" type="submit">
                                        Hapus
                                    </button>
                                </form>

                                <a href="{{ route('products.edit', $p->id) }}" class="btn btn-warning">
                                    Edit
                                </a>
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-4">
                        <span>Tidak ada data produk.</span>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
@endsection
