<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Halaman Depan</title>
    @vite(['resources/css/app.css', 'resources/css/app.css'])
</head>

<body class="p-4">
    @if (!isset($equipment))
        <h2 class="text-primary fw-bold text-center fs-2 mb-5">Daftar peralatan di EventGear</h2>

        <div class="d-flex align-items-center justify-content-between">
            <form action={{ route('welcome') }} method="GET">
                <div class="d-flex align-items-center gap-2" style="width: 600px;">
                    <input class="form-control" type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari peralatan..." />

                    <button type="submit" class="btn btn-primary text-white">
                        Cari
                    </button>

                    @if (request('search'))
                        <a href="{{ route('welcome') }}" class="btn btn-secondary text-white">
                            Kembali
                        </a>
                    @endif
                </div>
            </form>

            <a href="{{ route('welcome') }}">
                {{ $equipments->links() }}
            </a>
        </div>

        <div class="mt-5 row g-3">

            @forelse ($equipments as $equipment)
                <div class="col-md-3 card shadow-sm border-0 rounded rounded-3">
                    <div style="height: 230px;" class="overflow-hidden rounded-t rounded-3">
                        <img src="{{ asset('storage/' . $equipment->image) }}" class="w-100 h-100 object-fit-cover" />
                    </div>

                    <div class="p-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <h4 class="text-primary fw-bold text-truncate">{{ $equipment->name }}</h4>
                            <span class="badge bg-primary-subtle border border-primary-subtle text-primary">Stok:
                                {{ $equipment->stock }}</span>
                        </div>

                        <span class="fw-bold">Harga {{ $equipment->price_per_day }} / hari</span>

                        <a href="{{ route('welcome.show', $equipment->id) }}" class="btn btn-primary text-white mt-5">
                            Lihat detail
                        </a>
                    </div>

                </div>
            @empty
                <div style="height: 100px;" class="d-flex justify-content-center align-items-center">
                    Peralatan tidak ditemukan.
                </div>
            @endforelse
        </div>
    @else
        <div class="min-vh-90 d-flex justify-content-center align-items-center">
            <div class="card d-flex shadow-sm border rounded rounded-3">
                <div style="height: 230px;" class="overflow-hidden rounded-t rounded-3">
                    <img src="{{ asset('storage/' . $equipment->image) }}" class="w-100 h-100 object-fit-cover" />
                </div>

                <div class="p-4">
                    <div class="d-flex align-items-center justify-content-between gap-4">
                        <h4 class="text-primary fw-bold">{{ $equipment->name }}</h4>
                        <span class="badge bg-primary-subtle border border-primary-subtle text-primary">Stok:
                            {{ $equipment->stock }}</span>
                    </div>

                    <div class="d-flex flex-column gap-2 mb-3">
                        <p class="text-muted">
                            {{ $equipment->description }}
                        </p>

                        <span class="fw-bold">Harga {{ $equipment->price_per_day }} / hari</span>
                    </div>

                    <a href="{{ route('welcome') }}" class="btn btn-secondary text-white">
                        Kembali
                    </a>
                </div>

            </div>
        </div>
    @endif

</body>

</html>
