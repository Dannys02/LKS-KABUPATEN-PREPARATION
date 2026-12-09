<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Halaman Depan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .category {
            position: absolute;
            top: 10px;
            left: 10px;
        }
    </style>
</head>

<body class="p-4">
    <div class="d-flex justify-content-between align-items-center">
        <h2 class="fw-bold">
            Daftar Item di RentalApp
        </h2>

        <form action="{{ route('welcome') }}" method="GET">
            <div class="d-flex gap-2 align-items-center">
                <input class="form-control" type="search" name="search" value="{{ request('search') }}"
                    placeholder="cari nama item..." />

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

    @if ($items->isNotEmpty())
        <div class="mt-5 grid">
            @foreach ($items as $item)
                <div class="card shadow-lg rounded-4 border-0 overflow-hidden">
                    <span
                        class="category badge bg-primary-subtle text-primary border-primary-subtle">{{ $item->category?->name }}</span>

                    <div class="overflow-hidden" style="200px;">
                        <img src="{{ asset('storage/' . $item->image) }}" class="h-100 w-100 object-fit-cover" />
                    </div>

                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h4 class="text-primary fw-bold">{{ $item->name }}</h4>
                            <span class="badge bg-primary-subtle text-primary border-primary-subtle">Stok tersisa:
                                {{ $item->stock }}</span>
                        </div>

                        <div class="">
                            <h4 class="fw-bold fs-5">Rp {{ number_format($item->price_per_day, 0, ',', '.') }}</h4>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="min-vh-100 d-flex align-items-center justify-content-center">
            Tidak ada data atau tidak ditemukan.
        </div>
    @endif

    <div class="mt-3">
        {{ $items->links() }}
    </div>
</body>

</html>
