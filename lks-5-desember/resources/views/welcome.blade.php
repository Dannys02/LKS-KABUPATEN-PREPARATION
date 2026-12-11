{{-- // HARUS DIPAHAMI: seluruh halaman --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Halaman depan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .card {
            transition: all 0.3s ease;
        }

        .card-img-top {
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-10px);
        }

        .card-img-top:hover {
            transform: scale(1.1);
        }
    </style>
</head>

<body>
    <div class="p-4">
        @if (!isset($item))
            <h2 class="text-center text-primary fw-bold mb-5">Daftar item produk di RentalApp</h2>

            <div class="row g-3 gap-3">
                @forelse ($items as $i)
                    <div class="col-md-3 card shadow shadow-sm h-100 border border-0 rounded rounded-3 overflow-hidden">
                        <div style="height: 260px;">
                            <img src="{{ asset('storage/' . $i->image) }}"
                                class="card-img-top w-100 h-100 object-fit-cover" />
                        </div>

                        <div class="p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <h4 class="fw-bold text-primary text-truncate">{{ $i->name }}</h4>
                                <span
                                    class="badge bg-primary-subtle text-primary border border-primary-subtle py-2 px-4">{{ $i->category?->name }}</span>
                            </div>
                            <p class="fw-bold">{{ number_format($i->price_per_day, 0, ',', '.') }} / hari</p>

                            <div>
                                <a href="{{ route('welcome.detail', $i->id) }}" class="btn btn-primary text-white">
                                    Lihat detail
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                @endforelse
            </div>
        @else
            <div class="container py-4">
                <div class="border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="row g-0">

                        <!-- Kolom Kiri: Gambar -->
                        <div class="col-md-5 bg-light" style="min-height: 300px;">
                            <img src="{{ asset('storage/' . $item->image) }}"
                                class="w-100 h-100 object-fit-cover" alt="{{ $item->name }}">
                        </div>

                        <!-- Kolom Kanan: Informasi Detail -->
                        <div class="col">
                            <div class="card-body p-4 p-lg-5 d-flex flex-column h-100">

                                <!-- Kategori & Status Stok -->
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span
                                        class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2">
                                        {{ $item->category?->name ?? 'Tanpa Kategori' }}
                                    </span>
                                    <span
                                        class="badge {{ $item->stock > 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} px-3 py-2">
                                        {{ $item->stock > 0 ? 'Stok: ' . $item->stock : 'Stok Habis' }}
                                    </span>
                                </div>

                                <!-- Nama Barang -->
                                <h2 class="fw-bold mb-3">{{ $item->name }}</h2>

                                <!-- Harga Sewa per Hari -->
                                <div class="mb-4">
                                    <span class="fs-3 fw-bold text-primary">
                                        Rp {{ number_format($item->price_per_day, 0, ',', '.') }}
                                    </span>
                                    <span class="text-muted">/ hari</span>
                                </div>

                                <!-- Tombol Aksi (Rata Bawah) -->
                                <div class="mt-auto pt-3 border-top d-flex gap-2">
                                    <a href="{{ url()->previous() }}"
                                        class="btn btn-outline-secondary px-4">Kembali</a>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>

        @endif

    </div>
</body>

</html>
