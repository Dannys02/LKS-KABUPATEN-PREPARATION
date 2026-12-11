<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sistem Rental</title>
    @vite(['resources/css/app.css', 'resources/css/app.js'])

    <style>
        .sidebar {
            position: fixed;
            transform: translateX(0);
            display: flex;
            flex-direction: column;
            width: 250px;
            z-index: 90000;
            min-height: 100vh;
            background: rgb(3, 86, 182);
        }

        .main {
            min-width: 0;
            padding: 1.5rem 1.5rem 1.5rem 18rem;
        }

        @media (max-width: 576px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main {
                padding-left: 1.5rem !important;
            }
        }

        .nav-link {
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            background: rgb(2, 69, 146);
        }
    </style>
</head>

<body class="d-flex">
    <aside id="sidebar" class="sidebar text-white p-3">
        <h2 style="font-size: 24px; font-weight: bold;">Rental Dannys</h2>
        <hr />
        <nav class="d-flex flex-column gap-2 flex-grow-1">
            <a style="{{ request()->routeIs('products.*') ? 'background: rgb(2, 69, 146)' : '' }}"
                href="{{ route('products.index') }}"
                class="nav-link text-white d-block p-2 text-decoration-none">Produk</a>

            <a style="{{ request()->routeIs('rentals.*') ? 'background: rgb(2, 69, 146)' : '' }}"
                href="{{ route('rentals.index') }}"
                class="nav-link text-white d-block p-2 text-decoration-none">Rental</a>

            <a style="{{ request()->routeIs('profile*') ? 'background: rgb(2, 69, 146)' : '' }}"
                href="{{ route('profile') }}"
                class="nav-link text-white d-block p-2 text-decoration-none">Pengaturan</a>

            <form action="{{ route('logout') }}" class="mt-auto" method="POST">
                @csrf
                <button class="btn btn-danger w-100" type="submit">Keluar</button>
            </form>
        </nav>
    </aside>

    <main class="main flex-grow-1">
        <button id="toggleSidebar" class="btn border-0 p-1 mb-3 d-flex flex-column gap-1 d-md-none" style="width: 34px;"
            type="button">
            <span class="d-block bg-dark rounded-pill" style="height: 5px"></span>
            <span class="d-block bg-dark rounded-pill" style="height: 5px"></span>
            <span class="d-block bg-dark rounded-pill" style="height: 5px"></span>
        </button>

        @yield('content')
    </main>

    <script>
        const hamburger = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');

        hamburger.addEventListener('click', () => {
            sidebar.classList.toggle('show');
        });

        document.addEventListener('click', (e) => {
            if (!hamburger.contains(e.target) && !sidebar.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        })
    </script>
</body>

</html>
