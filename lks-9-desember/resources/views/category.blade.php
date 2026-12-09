@extends('layouts.app')

@section('content')
    @if (!isset($categoryShow))
        <h2 class="fw-bold mb-5">
            Manajemen Kategori
        </h2>

        <form action="{{ isset($categoryEdit) ? route('categories.update', $categoryEdit->id) : route('categories.store') }}"
            method="POST">
            @csrf

            @isset($categoryEdit)
                @method('PUT')
            @endisset

            <div class="d-flex flex-column gap-3">
                <div class="form-group">
                    <label class="form-label" for="name">Nama Kategori:</label>
                    <input class="form-control" type="text" name="name"
                        value="{{ old('name', $categoryEdit->name ?? '') }}" placeholder="Masukan nama kategori" />
                    @error('name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="name">Deskripsi:</label>
                    <textarea class="form-control" type="text" name="description" placeholder="Masukan deskripsi">{{ old('description', $categoryEdit->description ?? '') }}</textarea>
                    @error('description')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>


            @if (isset($categoryEdit))
                <button type="submit" class="mt-3 btn btn-warning">
                    Edit
                </button>
                <a href="{{ route('categories.index') }}" class="mt-3 btn btn-outline-secondary">
                    Kembali
                </a>
            @else
                <button type="submit" class="mt-3 btn btn-primary text-white">
                    Masuk
                </button>
            @endif
        </form>

        <div class="mt-5 card shadow-sm rounded-3 border-0 p-4">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="fw-bold">
                    Daftar kategori
                </h2>

                <form action="{{ route('categories.index') }}" method="GET">
                    <div class="d-flex gap-2 align-items-center">
                        <input class="form-control" type="search" name="search" value="{{ request('search') }}"
                            placeholder="cari nama kategori..." />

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
        </div>

        <div class="mt-3 table-responsive">
            <table class="table table-hover table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>
                            Nama item
                        </th>
                        <th>
                            Kategori
                        </th>
                        <th class="text-center">
                            Stok
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>
                                {{ $categories->firstItem() + $loop->index }}
                            </td>
                            <td>
                                {{ $category->name }}
                            </td>
                            <td>
                                <div class="d-flex justify-content-center align-items-center gap-2">
                                    @if (isset($categoryEdit))
                                        <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning">
                                            Edit
                                        </a>
                                    @else
                                        <a href="{{ route('categories.show', $category->id) }}"
                                            class="btn btn-primary text-white">
                                            Detail
                                        </a>
                                        <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning">
                                            Edit
                                        </a>

                                        <button type="button" class="btn btn-danger"
                                            onclick="bukaModal('{{ $category->id }}')">
                                            Hapus
                                        </button>

                                        <div id="modalHapus" class="modal-custom">
                                            <div class="modal-box">
                                                <h5 class="fw-bold">Konfirmasi Hapus</h5>
                                                <p>Yakin ingin menghapus kategori ini?</p>

                                                <div class="d-flex justify-content-end gap-2">
                                                    <button onclick="tutupModal()" class="btn btn-secondary">
                                                        Batal
                                                    </button>

                                                    <form id="formHapus" method="POST">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button class="btn btn-danger">Ya, Hapus</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">
                                Tidak ada data atau tidak ditemukan
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $categories->links() }}
        </div>
    @else
        <div class="mb-4">
            <a href="{{ route('categories.index') }}" class="text-decoration-none text-muted">
                <i class="bi bi-arrow-left"></i> Kembali ke kategori
            </a>
            <h2 class="fw-bold mt-3 mb-1">Detail Kategori</h2>
            <p class="text-muted mb-0">Informasi lengkap kategori yang dipilih.</p>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="p-4 bg-light border-bottom">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="badge bg-primary-subtle text-primary mb-2">
                            KATEGORI
                        </span>
                        <h3 class="fw-bold mb-0">
                            {{ $categoryShow->name }}
                        </h3>
                    </div>

                    <div class="bg-white rounded-3 p-3 shadow-sm">
                        <i class="bi bi-tags text-primary fs-3"></i>
                    </div>
                </div>
            </div>

            <div class="p-4">
                <h6 class="fw-bold text-secondary mb-2">
                    Deskripsi Kategori
                </h6>

                <p class="text-muted mb-4">
                    {{ $categoryShow->description ?: 'Belum ada deskripsi kategori.' }}
                </p>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary px-4">
                        Kembali
                    </a>

                    <a href="{{ route('categories.edit', $categoryShow->id) }}" class="btn btn-warning px-4">
                        <i class="bi bi-pencil-square me-1"></i> Edit Kategori
                    </a>
                </div>
            </div>
        </div>
    @endif

    <script>
        function bukaModal(id) {
            document.getElementById('modalHapus').style.display = 'flex';

            document.getElementById('formHapus').action = '/management/categories/' + id;
        }

        function tutupModal() {
            document.getElementById('modalHapus').style.display = 'none';
        }
    </script>
@endsection
