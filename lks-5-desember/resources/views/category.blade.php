@extends('layouts.app')

@section('content')
    <div class="mt-3">
        @if (!isset($categoryShow))
            <div class="">
                @if (isset($categoryEdit))
                    <h4 class="fw-bold">Edit kategori</h4>
                @else
                    <h4 class="fw-bold">Tambahkan kategori</h4>
                @endif

                <form
                    action="{{ isset($categoryEdit) ? route('categories.update', $categoryEdit->id) : route('categories.store') }}"
                    method="POST">
                    @csrf

                    @isset($categoryEdit)
                        @method('PUT')
                    @endisset

                    <div class="card shadow-sm border border-0 p-4 mb-3">

                        <div class="form-group mb-3">
                            <label class="form-label" for="">Nama kategori:</label>
                            <input class="form-control" type="text" name="name"
                                value="{{ old('name', $categoryEdit->name ?? '') }}" placeholder="Contoh: David gadjet" />
                            @error('name')
                                <span class="text-danger fs-6">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="">Nama kategori:</label>
                            <textarea class="form-control" name="description" placeholder="deskripsi anda">{{ old('description', $categoryEdit->description ?? '') }}</textarea>
                            @error('description')
                                <span class="text-danger fs-6">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    @if (isset($categoryEdit))
                        <button type="submit" class="btn btn-warning">
                            Perbarui
                        </button>

                        <a href="{{ route('categories.index') }}" type="submit" class="btn btn-secondary">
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
                    <h4>Daftar kategori</h4>
                    <form action="{{ route('categories.index') }}" method="GET">
                        <div class="d-flex gap-2 align-items-center">
                            <div class="form-group">
                                <input class="form-control" type="text" name="search" value="{{ request('search') }}"
                                    placeholder="Cari kategori..." />
                            </div>

                            <button type="submit" class="btn btn-primary text-white">
                                cari
                            </button>

                            @if (request('search'))
                                <a href="{{ route('categories.index') }}" class="btn btn-secondary text-white">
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
                                <th>Nama</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($categories as $category)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $category->name }}</td>
                                    <td class="d-flex justify-content-center align-items-center gap-2">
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

                    <div class="mt-3">
                        {{ $categories->links() }}
                    </div>
                </div>
            </div>
        @else
            <div class="mb-3 card shadow shadow-sm rounded rounded-3 border border-0 p-4 flex flex-column">
                <h4 class="fw-bold">Detail kategori</h4>

                <h5 class="fw-bold">{{ $categoryShow->name }}</h5>
                <p class="text-muted text-justify">{{ $categoryShow->description }}</p>
            </div>

            <a href="{{ route('categories.index') }}" class="btn btn-secondary text-white">
                Kembali
            </a>
        @endif
    </div>
@endsection
