<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dashboard Manajemen</title>
    <style>
        *::-webkit-scrollbar {
            display: none;
        }

        .aside {
            position: fixed;
            height: 100vh;
        }

        .nav a {
            font-weight: bold;
            color: white;
            border-radius: 10px;
            text-decoration: none;
            padding: 10px 10px;
            transition: all 0.3s ease;
        }

        .nav a:hover {
            background: rgb(225, 238, 255, 0.2);
        }

        main {
            margin-left: 230px;
            min-width: 0;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}" />
</head>

<body>
    <div class="d-flex min-vh-100">
        <aside class="aside bg-primary text-white p-3 flex-shrink-0 d-flex flex-column" style="width: 230px;">
            <h4 class="mb-4">Rental System</h4>

            <nav class="nav flex-column gap-2">
                <a style="{{ request()->routeIs('dashboard') ? 'background: rgb(225, 238, 255, 0.2);' : '' }}"
                    class="nav-link text-white" href="{{ route('dashboard') }}">Dashboard</a>
                <a style="{{ request()->routeIs('categories.*') ? 'background: rgb(225, 238, 255, 0.2);' : '' }}"
                    class="nav-link text-white" href="{{ route('categories.index') }}">Kategori</a>
                <a style="{{ request()->routeIs('items.*') ? 'background: rgb(225, 238, 255, 0.2);' : '' }}"
                    class="nav-link text-white" href="{{ route('items.index') }}">Item Produk</a>
                <a style="{{ request()->routeIs('rentals.*') ? 'background: rgb(225, 238, 255, 0.2);' : '' }}"
                    class="nav-link text-white" href="{{ route('rentals.index') }}">Transaksi Rental</a>
            </nav>

            <form style="margin-top: auto;" action={{ route('logout') }} method="POST">
                @csrf

                <button class="btn btn-danger text-white w-100" type="submit">
                    Keluar
                </button>
            </form>
        </aside>

        <main class="flex-grow-1 bg-light p-4">
            <header class="card shadow-sm border-0 px-3 py-2 mb-4 rounded rounded-3">
                @if (request()->routeIs('categories.*'))
                    <h4 class="fs-4">Manajemen Kategori</h4>
                @elseif (request()->routeIs('items.*'))
                    <h4 class="fs-4">Manajemen Item Produk</h4>
                @elseif (request()->routeIs('rentals.*'))
                    <h4 class="fs-4">Manajemen Transaksi Rental</h4>
                @else
                    <h4 class="fs-4">Selamat datang di dashboard, <span
                            class="text-primary">{{ Auth::user()->name }}</span></h4>
                @endif
            </header>

            @yield('content')
        </main>
    </div>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
