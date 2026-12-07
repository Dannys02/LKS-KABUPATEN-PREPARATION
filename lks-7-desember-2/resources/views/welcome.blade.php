<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css'])
    <title>Halaman Depan</title>
    <style>
        .badge {
            width: fit-content;
        }
    </style>
</head>

<body class="p-4">
    @if (!isset($itemDetail))
        <div class="d-flex justify-content-between align-items-center p-3 mb-5">
            <h2 class="fw-bold">Daftar item di RentalApp</h2>

            <form action="{{ route('welcome') }}" method="GET">
                <div class="d-flex align-items-center gap-2">
                    <input class="form-control" type="search" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama item..." />

                    <button type="submit" class="btn btn-primary text-white">
                        Cari
                    </button>

                    @if (request('search'))
                        <a href="{{ route('welcome') }}" class="btn btn-outline-secondary">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="row g-3 gap-3">
            @forelse ($items as $i)
                <div class="col-md-3 overflow-hidden rounded-3 shadow-sm border-0">
                    <div style="height: 240px;" class="overflow-hidden">
                        <img class="object-fit-cover h-100 w-100 rounded-3" src="{{ asset('storage/' . $i->image) }}" />
                    </div>

                    <div class="p-4 d-flex flex-column gap-2">
                        <h3 class="text-primary text-truncate">{{ $i->name }}</h3>
                        <span class="badge bg-primary-subtle border-primary-subtle text-primary">Stok tersisa:
                            {{ $i->stock }}</span>
                        <span class="fw-bold">Rp {{ $i->price_per_day }}/hari</span>

                        <a href="{{ route('welcome.detail', $i->id) }}" class="btn btn-primary">
                            Lihat deskripsi
                        </a>
                    </div>
                </div>
            @empty
                <div class="min-vh-80 d-flex justify-content-center align-items-center">
                    <span class="text-muted">
                        Tidak ada data atau tidak ditemukan
                    </span>
                </div>
            @endforelse
        </div>

        <div class="mt-3">
            {{ $items->links() }}
        </div>
    @else
        <h2 class="fw-bold">Deskripsi item:</h2>
        <p class="italic text-justify-between">{{ $itemDetail->description }}</p>

        <a href="{{ route('welcome') }}" class="mt-5 btn btn-outline-secondary">
            Kembali
        </a>
    @endif
</body>

</html>
