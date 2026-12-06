<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Halaman manajemen</title>
    @vite(['resources/css/app.css', 'resources/css/app.css'])
    <style>
        *::-webkit-scrollbar {
            display: none;
        }

        aside {
            width: 260px;
            position: fixed;
            height: 100dvh;
            top: 0;
            left: 0;
            z-index: 99999;
        }

        @media (max-width: 576px) {
            aside {
                transform: translateX(-100%);
            }

            main {
                margin-left: 0 !important;
                width: 100%;
                }
        }

        main {
            margin-left: 260px;
            min-width: 0;
        }

        .nav-link {
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            background: rgb(136, 136, 136, 0.2);
        }

        .alert-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            animation: fade-up 0.5s ease-in-out forwards, fade-out 0.5s ease-in-out 5s forwards;
        }

        @keyframes fade-up {
            from {
                opacity: 0;
                transform: translateX(100%);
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
                transform: translateX(100%);
            }
        }
    </style>
</head>

<body>
    <div class="d-flex min-vh-100">
        <aside class="p-4 d-flex flex-column bg-black">
            <h2 class="text-white text-primary mb-3">EventGear</h2>

            <nav class="d-flex flex-column gap-2">
                <a href="{{ route('dashboard.index') }}" class="nav-link text-white p-2 rounded rounded-3"
                    style="{{ request()->routeIs('dashboard.index') ? 'background: rgb(136, 136, 136, 0.2);' : '' }}">Dashboard</a>
                <a href="{{ route('categories.index') }}" class="nav-link text-white p-2 rounded rounded-3"
                    style="{{ request()->routeIs('categories.*') ? 'background: rgb(136, 136, 136, 0.2);' : '' }}">Kategori</a>
                <a href="{{ route('equipments.index') }}" class="nav-link text-white p-2 rounded rounded-3"
                    style="{{ request()->routeIs('equipments.*') ? 'background: rgb(136, 136, 136, 0.2);' : '' }}">Equipment</a>
                <a href="{{ route('rentals.index') }}" class="nav-link text-white p-2 rounded rounded-3"
                    style="{{ request()->routeIs('rentals.*') ? 'background: rgb(136, 136, 136, 0.2);' : '' }}">Transaksi</a>
            </nav>

            <form style="margin-top: auto;" action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-danger text-white w-100 fw-bold">
                    Logout
                </button>
            </form>
        </aside>

        <main class="p-4 flex-grow-1">
            @if (session('success'))
                <div class="alert-notification bg-success text-white py-2 px-4 rounded rounded-3">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert-notification bg-danger text-white py-2 px-4 rounded rounded-3">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
