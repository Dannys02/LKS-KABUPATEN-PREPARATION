<!DOCTYPE html>
<html>

<head>
    @vite(['resources/css/app.css'])
    <style>
        .nav-link {
            transition: all 0.3s ease-in-out;
        }

        .nav-link:hover {
            background: rgb(134, 134, 134, 0.2);
        }

        aside {
            position: fixed;
            z-index: 99999;
            height: 100vh;
            transform: translateX(0);
        }

        main {
            margin-left: 230px;
            min-width: 0;
        }

        @media (max-width: 576px) {
            aside {
                transform: translateX(-100%);
            }

            main {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>
    <div class="d-flex">
        <aside class="p-4 d-flex flex-column bg-black">
            <h2 class="text-primary text-center fs-2 mb-5">RentalApp</h2>

            <nav class="d-flex flex-column gap-3">
                <a href="{{ route('dashboard') }}" class="nav-link text-white py-2 px-4 rounded-3 fw-bold"
                    style="{{ request()->routeIs('dashboard') ? 'background: rgb(134, 134, 134, 0.2);' : '' }}">Dashboard</a>
                <a href="{{ route('categories.index') }}" class="nav-link text-white py-2 px-4 rounded-3 fw-bold"
                    style="{{ request()->routeIs('categories.*') ? 'background: rgb(134, 134, 134, 0.2);' : '' }}">Kategori</a>
                <a href="{{ route('items.index') }}" class="nav-link text-white py-2 px-4 rounded-3 fw-bold"
                    style="{{ request()->routeIs('items.*') ? 'background: rgb(134, 134, 134, 0.2);' : '' }}">Item</a>
                <a href="{{ route('rentals.index') }}" class="nav-link text-white py-2 px-4 rounded-3 fw-bold"
                    style="{{ request()->routeIs('rentals.*') ? 'background: rgb(134, 134, 134, 0.2);' : '' }}">Transaksi
                    Rental</a>
            </nav>

            <form style="margin-top: auto;" action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="w-100 btn btn-danger text-white">
                    Keluar
                </button>
            </form>
        </aside>

        <main class="p-4 flex-grow-1">
            @yield('content')
        </main>
    </div>
</body>

</html>
