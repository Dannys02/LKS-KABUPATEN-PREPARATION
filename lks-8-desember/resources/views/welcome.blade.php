<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width"/>
    @vite(['resources/css/app.css'])
    <title>Halaman Landing</title>
    <style>
        .grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        @media (max-width: 576px) {
            .grid {
                grid-template-columns: repeat(1, 1fr);
            }
        }
    </style>
</head>

<body class="p-4">
    @if (!isset($item))
        <div class="mb-3 d-flex align-items-center justify-content-between">
            <h2 class="fw-bold">
                Daftar Item
            </h2>

            <form class="d-flex align-items-center gap-2" action="{{ route('welcome') }}" method="GET">
                <input class="form-control" type="text" name="search" placeholder="Cari nama item..."
                    value="{{ request('search') }}" />

                <button type="submit" class="btn btn-primary text-white">
                    Cari
                </button>

                @if (request('search'))
                    <a href="{{ route('welcome') }}" type="submit" class="btn btn-outline-secondary">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="mt-3">
            {{ $items->links() }}
        </div>

        @if ($items->isNotEmpty())
            <div class="grid">
                @foreach ($items as $item)
                    <div class="shadow-lg rounded-4 border-0 h-100 d-flex flex-column overflow-hidden">
                        <div style="height: 240px;" class="overflow-hidden">
                            <img src="{{ asset('storage/' . $item->image) }}" class="object-fit-cover h-100 w-100" />
                        </div>

                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="mb-2 d-flex justify-content-between align-items-start" style="height: 55px;">
                                <h2 class="text-primary fs-5 fw-bold">{{ $item->name }}</h2>
                                <span class="badge bg-primary-subtle border border-primary-subtle text-primary">
                                    Stok tersisa: {{ $item->stock }}
                                </span>
                            </div>

                            <div class="mb-3">
                                <span class="fw-bold">
                                    Rp {{ number_format($item->price_per_day, 0, ',', '.') }}/hari</span>
                            </div>

                            <a href="{{ route('welcome.detail', $item->id) }}" class="mt-auto btn btn-primary text-white">
                                Deskripsi lengkap
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="min-vh-80 w-100 d-flex justify-content-center align-items-center">
                <span class="text-center">Data tidak ada atau tidak ditemukan</span>
            </div>
        @endif
    @else
        <h2>Deskripsi:</h2>
        <p class="text-muted">{{ $item->description }}</p>
        <a href="{{ route('welcome') }}" class="mt-3 btn btn-outline-secondary">
            Kembali
        </a>
    @endif
</body>

</html>
