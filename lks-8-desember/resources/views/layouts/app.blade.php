<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width">
    @vite(['resources/css/app.css'])
    <title>Halaman Admin</title>
    <style>
        .nav-link {
            transition: all 0.3s ease-in-out;
        }

        .nav-link:hover {
            background: rgb(133, 133, 133, 0.2);
        }

        aside {
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
        }

        main {
            margin-left: 220px;
            min-width: 0;
        }

        .alert-notif {
            position: fixed;
            z-index: 999;
            right: 20px;
            border-radius: 5px;
            animation: fade-up 0.5s ease-in-out forwards, fade-out 0.5s ease-in-out 5s forwards;
        }

        @keyframes fade-up {
            from {
                opacity: 0;
                transform: translateX(300px);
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
                transform: translateX(300px);
            }
        }

        @media (max-width: 576px) {
            aside {
                left: 100%;
            }

            main {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>
    <div class="d-flex">
        <aside class="min-vh-100 p-4 bg-black d-flex flex-column">
            <h2 class="mb-5 text-primary fw-bold">
                RentalApp
            </h2>

            <nav class="d-flex flex-column gap-3">
                <a href="{{ route('dashboard') }}" class="nav-link py-2 px-4 text-white fw-bold rounded-3"
                    style="{{ request()->routeIs('dashboard') ? 'background: rgb(133, 133, 133, 0.2);' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('categories.index') }}" class="nav-link py-2 px-4 text-white fw-bold rounded-3"
                    style="{{ request()->routeIs('categories.*') ? 'background: rgb(133, 133, 133, 0.2);' : '' }}">
                    Kategori
                </a>
                <a href="{{ route('items.index') }}" class="nav-link py-2 px-4 text-white fw-bold rounded-3"
                    style="{{ request()->routeIs('items.*') ? 'background: rgb(133, 133, 133, 0.2);' : '' }}">
                    Item
                </a>
                <a href="{{ route('rentals.index') }}" class="nav-link py-2 px-4 text-white fw-bold rounded-3"
                    style="{{ request()->routeIs('rentals.*') ? 'background: rgb(133, 133, 133, 0.2);' : '' }}">
                    Transaksi
                </a>
            </nav>

            <form style="margin-top: auto;" action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-danger text-white w-100">
                    Logout
                </button>
            </form>
        </aside>

        <main class="p-4 flex-grow-1">
            @if (session('success'))
                <span class="alert-notif fw-bold bg-success-subtle py-2 px-4 text-success border-success-subtle">
                    {{ session('success') }}
                </span>
            @endif

            @if (session('error'))
                <span class="alert-notif fw-bold bg-danger-subtle py-2 px-4 text-danger border-danger-subtle">
                    {{ session('error') }}
                </span>
            @endif

            @yield('content')
        </main>
    </div>
</body>

</html>
