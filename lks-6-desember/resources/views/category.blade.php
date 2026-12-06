@extends('layouts.app')

@section('content')
    @if (!isset($categoryShow))
        <h2>Manajemen Kategori</h2>
        <form action="{{ isset($categoryEdit) ? route('categories.update', $categoryEdit->id) : route('categories.store') }}"
            method="POST">
            @csrf

            @isset($categoryEdit)
                @method('PUT')
            @endisset
            <div class="d-flex flex-column gap-2">
                <div class="form-group">
                    <label class="form-label" for="name">Nama kategori:</label>
                    <input class="form-control" type="text" name="name" placeholder="nama kategori"
                        value="{{ old('name', $categoryEdit->name ?? '') }}" />
                    @error('name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Deskripsi:</label>
                    <textarea rows="6" class="form-control" name="description" placeholder="isi deskripsi">{{ old('description', $categoryEdit->description ?? '') }}</textarea>
                    @error('description')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="d-flex align-items-center gap-2">
                    @if (isset($categoryEdit))
                        <button type="submit" class="mt-3 btn btn-warning">
                            Edit
                        </button>

                        <a href="{{ route('categories.index') }}" type="submit" class="mt-3 btn btn-secondary text-white">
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
                            <th>Name</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="table-light">
                        @forelse ($categories as $category)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $category->name }}</td>
                                <td>
                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                        @if (isset($categoryEdit))
                                            <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning">
                                                Edit
                                            </a>
                                        @else
                                            <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning">
                                                Edit
                                            </a>
                                            <a href="{{ route('categories.show', $category->id) }}"
                                                class="btn btn-primary text-white">
                                                Detail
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
                                <td colspan="3" class="text-center">
                                    Tidak ada data atau tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm rounded-4 mt-4">
            <div class="card-body p-4">
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-2">
                    Detail Kategori
                </span>

                <h3 class="fw-bold text-dark mb-3">{{ $categoryShow->name }}</h3>

                <p class="text-muted small text-uppercase fw-semibold mb-1">Deskripsi</p>
                <div class="bg-light border-start border-primary border-4 p-3 rounded-3 text-secondary mb-4">
                    {{ $categoryShow->description ?: 'Tidak ada deskripsi.' }}
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('categories.edit', $categoryShow->id) }}" class="btn btn-warning px-3 rounded-3">
                        Edit
                    </a>
                    <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary px-3 rounded-3">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    @endif

@endsection
