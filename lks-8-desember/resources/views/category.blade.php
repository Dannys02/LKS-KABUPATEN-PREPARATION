@extends('layouts.app')
@section('content')
    @if (!isset($categoryShow))
        <h2 class="fw-bold mb-3">Manajemen Kategori</h2>

        <form action="{{ isset($categoryEdit) ? route('categories.update', $categoryEdit->id) : route('categories.store') }}"
            method="POST">
            @csrf
            @isset($categoryEdit)
                @method('PUT')
            @endisset

            <div class="d-flex flex-column gap-3">
                <div class="form-group">
                    <label class="form-label">Nama kategori:</label>
                    <input class="form-control" type="text" name="name" placeholder="Masukan nama"
                        value="{{ old('name', $categoryEdit->name ?? '') }}" />
                    @error('name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi:</label>
                    <textarea class="form-control" type="text" name="description" placeholder="Tulis deskripsi">{{ old('description', $categoryEdit->description ?? '') }}</textarea>
                    @error('description')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="mt-3">

                @if (isset($categoryEdit))
                    <button type="submit" class="btn btn-warning">
                        Edit
                    </button>
                    <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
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
                    Daftar Kategori
                </h2>

                <form class="d-flex align-items-center gap-2" action="{{ route('categories.index') }}" method="GET">
                    <input class="form-control" type="text" name="search" placeholder="Cari nama kategori..."
                        value="{{ request('search') }}" />

                    <button type="submit" class="btn btn-primary text-white">
                        Cari
                    </button>

                    @if (request('search'))
                        <a href="{{ route('categories.index') }}" type="submit" class="btn btn-outline-secondary">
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
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td>{{ $categories->firstItem() + $loop->index }}</td>
                                <td>{{ $category->name }}</td>
                                <td>
                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                        @if (isset($categoryEdit))
                                            <a href="{{ route('categories.edit', $category->id) }}"
                                                class="btn btn-warning">
                                                Edit
                                            </a>
                                        @else
                                            <a href="{{ route('categories.show', $category->id) }}"
                                                class="btn btn-primary text-white">
                                                Detail
                                            </a>
                                            <a href="{{ route('categories.edit', $category->id) }}"
                                                class="btn btn-warning">
                                                Edit
                                            </a>
                                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST">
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
                                <td colspan="3" class="text-center">Data tidak ada atau tidak ditemukan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-3">
                    {{ $categories->links() }}
                </div>
            </div>
        </div>
    @else
        <h2 class="fw-bold mb-">Detail kategori</h2>
        <div class="card shadow-sm p-4 border-0 rounded-3">
            <div class="mb-3">
                <h4 class="fw-bold">Nama kategori:</h4>
                <span class="">{{ $categoryShow->name }}</span>
            </div>

            <div>
                <h4 class="fw-bold">Deskripsi:</h4>
                <span class="text-muted">{{ $categoryShow->description }}</span>
            </div>
        </div>

        <a href="{{ route('categories.index') }}" class="mt-3 btn btn-outline-secondary">
            Kembali
        </a>
    @endif
@endsection
