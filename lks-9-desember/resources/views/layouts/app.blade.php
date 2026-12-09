<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Halaman depan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .nav-link {
            transition: all 0.3s ease-in-out;
        }

        .nav-link:hover {
            background: rgb(131, 129, 129, 0.2);
        }

        aside {
            position: fixed;
            z-index: 999999;
            left: 0;
        }

        main {
            margin-left: 190px;
            min-width: 0;
        }

        th,
        td {
            white-space: nowrap;
        }

        .alert-notif {
            position: fixed;
            z-index: 9999;
            right: 20px;
            animation: fade-up 0.5s ease-in-out forwards, fade-out 0.5s ease-in-out 5s forwards;
        }

        @keyframes fade-up {
            from {
                opacity: 0;
                transform: translateX(200px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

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
    <div class="d-flex ">
        <aside class="bg-black min-vh-100 d-flex flex-column p-4">
            <h2 class="text-primary fs-3 text-center mb-5">
                RentalApp
            </h2>

            <nav class="d-flex flex-column gap-3">
                <a href="{{ route('dashboard') }}" class="nav-link text-white py-2 px-4 rounded-3 fw-bold"
                    style="{{ request()->routeIs('dashboard') ? 'background: rgb(131, 129, 129, 0.2);' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('categories.index') }}" class="nav-link text-white py-2 px-4 rounded-3 fw-bold"
                    style="{{ request()->routeIs('categories.*') ? 'background: rgb(131, 129, 129, 0.2);' : '' }}">
                    Kategori
                </a>
                <a href="{{ route('items.index') }}" class="nav-link text-white py-2 px-4 rounded-3 fw-bold"
                    style="{{ request()->routeIs('items.*') ? 'background: rgb(131, 129, 129, 0.2);' : '' }}">
                    Item
                </a>
                <a href="{{ route('rentals.index') }}" class="nav-link text-white py-2 px-4 rounded-3 fw-bold"
                    style="{{ request()->routeIs('rentals.*') ? 'background: rgb(131, 129, 129, 0.2);' : '' }}">
                    Rental
                </a>
            </nav>

            <form style="margin-top: auto;" action="{{ route('logout') }}" method="POST">
                @csrf

                <button class="w-100 btn btn-danger text-white">
                    Keluar
                </button>
            </form>
        </aside>

        <main class="p-4 flex-grow-1">

            @if (session('success'))
                <div class="alert-notif bg-success fw-bold border-success-subtle text-white py-2 px-4 rounded-3">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert-notif bg-danger fw-bold border-danger-subtle text-white py-2 px-4 rounded-3">
                    {{ session('error') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</body>

</html>
