@extends('layouts.app')

@section('content')
    <h2>Manajemen kategori</h2>
    <div class="">
        <form action="{{ isset($category) ? route('categories.update', $category->id) : route('categories.store') }}"
            method="POST">
            @csrf

            @isset($category)
                @method('PUT')
            @endisset

            <div class="form-group mb-3">
                <label class="form-label" for="name">Nama kategori:</label>
                <input type="text" class="form-control" name="name" value="{{ old('name', $category->name ?? '') }}" />
                @error('name')
                    <span class="text-danger">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            @if (isset($category))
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
        </form>
    </div>

    <div class="mt-4 card shadow-sm border-0 rounded-3">
        <div class="p-3 d-flex justify-content-between align-items-center">
            <h2 class="fw-bold">Daftar kategori</h2>

            <form action="{{ route('categories.index') }}" method="GET">
                <div class="d-flex align-items-center gap-2">
                    <input class="form-control" type="search" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama kategori..." />

                    <button type="submit" class="btn btn-primary text-white">
                        Cari
                    </button>

                    @if (request('search'))
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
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
                        <th>Nama</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($categories as $c)
                        <tr>
                            <td>{{ $categories->firstItem() + $loop->index }}</td>
                            <td>{{ $c->name }}</td>
                            <td>
                                <div class="d-flex align-items-center justify-content-center gap-2">

                                    <a href="{{ route('categories.edit', $c->id) }}" class="btn btn-warning">
                                        Edit
                                    </a>
                                    @if (!isset($category))
                                        <form style="margin: 0;" action="{{ route('categories.destroy', $c->id) }}"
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
                            <td class="text-center" colspan="3">Tidak ada data atau tidak ditemukan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-3">
                {{ $categories->links() }}
            </div>
        </div>
    </div>
@endsection
