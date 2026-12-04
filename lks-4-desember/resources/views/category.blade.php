@extends('layouts.app')
@section('content')
    @if (!isset($categoryShow))
        <form action="{{ isset($categoryEdit) ? route('categories.update', $categoryEdit->id) : route('categories.store') }}"
            method="POST">
            @csrf

            @isset($categoryEdit)
                @method('PUT')
            @endisset

            <div>
                <div class="form-group mb-3">
                    <label class="form-label" for="name">Nama:</label>
                    <input class="form-control" type="text" name="name"
                        value="{{ old('name', $categoryEdit->name ?? '') }}" class="form-input" placeholder="Isi nama" />
                    @error('name')
                        <span style="color: red; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="form-label" for="description">Deskripi:</label>
                    <textarea class="form-control" name="description" class="form-input" placeholder="Isi deskripsi">{{ old('description', $categoryEdit->description ?? '') }}</textarea>
                    @error('description')
                        <span style="color: red; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>

                @if (isset($categoryEdit))
                    <div>
                        <button type="submit" class="btn btn-primary">
                            Perbarui
                        </button>

                        <a href="{{ route('categories.index') }}" class="btn btn-secondary">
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

        <div class="mt-5 card shadow-sm border-0 rounded rounded-3">
            <div class="p-4 d-flex justify-content-between">
                <h4>Daftar kategori</h4>

                <form action="{{ route('categories.index') }}" method="GET">
                    <div style="display: flex; gap: 10px;">
                        <input class="form-control" class="form-input" type="text" name="search"
                            value="{{ request('search') }}" placeholder="Cari kategori..." />

                        <button class="btn btn-primary" type="submit">
                            Cari
                        </button>

                        @if (request('search'))
                            <a href="{{ route('categories.index') }}" class="btn btn-secondary"
                                type="submit">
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
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $c->name }}</td>
                                <td class="d-flex align-items-center justify-content-center gap-4">
                                    <a href="{{ route('categories.edit', $c->id) }}"
                                        style="background: yellow; color: black;" class="btn btn-warning">Edit</a>
                                    @if (!isset($categoryEdit))
                                        <a href="{{ route('categories.show', $c->id) }}" class="btn btn-primary text-white">Detail</a>

                                        <form action="{{ route('categories.destroy', $c->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger texh-white">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td style="text-align: center" colspan="3">
                                    Data tidak ada atau tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    @else
        <div>
            Nama: {{ $categoryShow->name }} <br />
            Deskripsi: {{ $categoryShow->description }}
        </div>

        <a href="{{ route('categories.index') }}" style="background: rgb(0, 140, 255);" class="btn">
            Kembali
        </a>
    @endif
@endsection
