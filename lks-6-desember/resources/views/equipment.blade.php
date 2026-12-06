@extends('layouts.app')

@section('content')
    @if (!isset($equipmentShow))
        <h2>Manajemen peralatan</h2>
        <form
            action="{{ isset($equipmentEdit) ? route('equipments.update', $equipmentEdit->id) : route('equipments.store') }}"
            method="POST" enctype="multipart/form-data">
            @csrf

            @isset($equipmentEdit)
                @method('PUT')
            @endisset

            <div class="d-flex flex-column gap-2">
                <div class="form-group">
                    <label class="form-label" for="image">Pilih gambar:</label>
                    <input class="form-control" type="file" name="image" placeholder="nama kategori"
                        value="{{ old('image', $equipmentEdit->image ?? '') }}" />
                    @error('image')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="image">Pilih kategori:</label>
                    <select class="form-control" name="category_id">
                        <option>-- Pilih kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $equipmentEdit->id ?? '') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="name">Nama peralatan:</label>
                    <input class="form-control" type="text" name="name" placeholder="nama kategori"
                        value="{{ old('name', $equipmentEdit->name ?? '') }}" />
                    @error('name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="price_per_day">harga per hari:</label>
                    <input class="form-control" type="number" name="price_per_day" placeholder="contoh: 10000"
                        value="{{ old('price_per_day', $equipmentEdit->price_per_day ?? '') }}" />
                    @error('price_per_day')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="stock">Stok:</label>
                    <input class="form-control" type="number" name="stock" placeholder="contoh: 1"
                        value="{{ old('stock', $equipmentEdit->stock ?? '') }}" />
                    @error('stock')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="low_stock">Batas stok:</label>
                    <input class="form-control" type="number" name="low_stock" placeholder="contoh: 1"
                        value="{{ old('low_stock', $equipmentEdit->low_stock ?? '') }}" />
                    @error('low_stock')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Deskripsi:</label>
                    <textarea rows="6" class="form-control" name="description" placeholder="isi deskripsi">{{ old('description', $equipmentEdit->description ?? '') }}</textarea>
                    @error('description')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="d-flex align-items-center gap-2">
                    @if (isset($equipmentEdit))
                        <button type="submit" class="mt-3 btn btn-warning">
                            Edit
                        </button>

                        <a href="{{ route('equipments.index') }}" type="submit" class="mt-3 btn btn-secondary text-white">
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

        <div class="mt-5 card shadow-sm border-0 rounded-3">
            <div class="">

            </div>

            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama peralatan</th>
                            <th>Kategori peralatan</th>
                            <th>stok</th>
                            <th>batas stok</th>
                            <th>harga per hari</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="table-light">
                        @forelse ($equipments as $equipment)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $equipment->name }}</td>
                                <td>{{ $equipment->category?->name }}</td>
                                <td>{{ $equipment->stock }}</td>
                                <td>{{ $equipment->low_stock }}</td>
                                <td>Rp {{ number_format($equipment->price_per_day, 0, ',', '.') }}</td>
                                <td>
                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                        @if (isset($equipmentEdit))
                                            <a href="{{ route('equipments.edit', $equipment->id) }}"
                                                class="btn btn-warning">
                                                Edit
                                            </a>
                                        @else
                                            <a href="{{ route('equipments.show', $equipment->id) }}"
                                                class="btn btn-primary text-white">
                                                Detail
                                            </a>

                                            <a href="{{ route('equipments.edit', $equipment->id) }}"
                                                class="btn btn-warning">
                                                Edit
                                            </a>

                                            <form action="{{ route('equipments.destroy', $equipment->id) }}"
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
                                <td colspan="6" class="text-center">
                                    Tidak ada data atau tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <h2>Detail peralatan</h2>

        <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
            <!-- Tambahkan flex-column flex-md-row agar responsif di layar HP -->
            <div class="d-flex flex-column flex-md-row">

                <!-- Pembungkus gambar: beri lebar tetap/persentase & flex-shrink-0 -->
                <div class="overflow-hidden flex-shrink-0" style="width: 300px; max-height: 300px;">
                    <img class="object-fit-cover h-100 w-100" src="{{ asset('storage/' . $equipmentShow->image) }}"
                        alt="{{ $equipmentShow->name }}" />
                </div>

                <!-- Bagian teks: gunakan flex-grow-1 agar mengisi sisa ruang -->
                <div class="p-4 flex-grow-1 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h4 class="text-primary fw-bold mb-0">{{ $equipmentShow->name }}</h4>
                            <span class="badge bg-primary-subtle border border-primary-subtle text-primary">
                                Stok: {{ $equipmentShow->stock }}
                            </span>
                        </div>

                        <p class="text-muted mb-0">{{ $equipmentShow->description }}</p>
                    </div>

                    <!-- Tombol kembali diletakkan di bagian bawah kanan/kiri -->
                    <div class="mt-4">
                        <a href="{{ route('equipments.index') }}" class="btn btn-outline-secondary">
                            Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

@endsection
