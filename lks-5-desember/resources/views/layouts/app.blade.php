<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Halaman admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        *::-webkit-scrollbar {
            display: none;
        }

        aside {
            width: 230px;
            position: fixed;
            z-index: 999999;
            height: 100dvh;
        }

        main {
            margin-left: 230px;
        }
    
        .nav-link {
            width: 100%;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            background: rgb(138, 138, 138, 0.2);
        }

        /* HARUS DIPAHAMI */
        .alert-notification {
            position: fixed;
            top: 10px;
            right: 10px;
            z-index: 999;
            animation: fade-up 0.3s ease-in-out forwards, fade-out 0.3s ease-in-out 5s forwards;
        }

        @keyframes fade-up {
            from {
                opacity: 0;
                transform: translateX(200px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* HARUS DIPAHAMI */
        @keyframes fade-out {
            from {
                opacity: 1;
                transform: translateX(0);
            }

            to {
                opacity: 0;
                transform: translateX(200px);
            }
        }
    </style>
</head>

<body>
    <div class="d-flex min-vh-100">
        <aside class="bg-black p-4 d-flex flex-column min-h-100">
            <h4 class="text-primary text-center border-b mb-3 fs-3">RentalApp</h4>

            <nav class="navbar d-flex flex-column align-items-start gap-3">
                <a style="{{ request()->routeIs('dashboard') ? 'background: rgb(138, 138, 138, 0.2)' : '' }}"
                    class="nav-link p-2 text-white fw-bold rounded rounded-3"
                    href="{{ route('dashboard') }}">Dashboard</a>
                <a style="{{ request()->routeIs('categories.*') ? 'background: rgb(138, 138, 138, 0.2)' : '' }}"
                    class="nav-link p-2 text-white fw-bold rounded rounded-3"
                    href="{{ route('categories.index') }}">Manajemen kategori</a>
                <a style="{{ request()->routeIs('items.*') ? 'background: rgb(138, 138, 138, 0.2)' : '' }}"
                    class="nav-link p-2 text-white fw-bold rounded rounded-3"
                    href="{{ route('items.index') }}">Manajemen item</a>
                <a style="{{ request()->routeIs('rentals.*') ? 'background: rgb(138, 138, 138, 0.2)' : '' }}"
                    class="nav-link p-2 text-white fw-bold rounded rounded-3"
                    href="{{ route('rentals.index') }}">Manajemen transaksi</a>
            </nav>

            <form style="margin-top: auto;" action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger text-white w-100">
                    Keluar
                </button>
            </form>
        </aside>

        <main class="p-4 flex-grow-1">
            <header class="card bg-primary text-white shadow-sm border border-0 p-4 w-100">
                {{-- HARUS DIPAHAMI --}}
                @php
                    $title = match (true) {
                        request()->routeIs('dashboard') => 'Selamat datang di dashboard, ' . Auth::user()->name,
                        request()->routeIs('categories.*') => 'Halaman kategori',
                        request()->routeIs('items.*') => 'Halaman item produk',
                        request()->routeIs('rentals.*') => 'Halaman transaksi rental',
                    }
                @endphp
                <h4>{{ $title }}</h4>
            </header>

            @if (session('success'))
                <div class="alert-notification bg-success p-3 fw-bold text-white rounded rounded-3">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert-notification bg-danger p-3 fw-bold text-white rounded rounded-3">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>

</html>
