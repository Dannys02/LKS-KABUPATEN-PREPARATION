<!DOCTYPE html>
<html>

<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="">
    <h1>LAYOUT TERPANGGIL</h1>
    
    <div class="">
        <aside>
            <h2>RentalApp</h2>

            <nav class="navbar">
                <a href="" class="">Dashboard</a>
                <a href="" class="">Kategori</a>
                <a href="" class="">Peralatan</a>
                <a href="" class="">Transaksi</a>
            </nav>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-danger text-white">
                    Keluar
                </button>
            </form>
        </aside>

        <main>
            @yield('content')
        </main>
    </div>
</body>

</html>
