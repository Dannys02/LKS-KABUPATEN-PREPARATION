<!DOCTYPE html>
<html>

<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .card {
            max-width: 100%;
            width: 350px;
        }
    </style>
</head>

<body class="min-vh-100 d-flex justify-content-center align-items-center">
    <div class="d-flex flex-column gap-4 p-4 card shadow-sm border-0 rounded rounded-3">
        <div class="text-center">
            <h2 class="text-primary ">RentalApp</h2>
            <span class="text-muted">Selamat datang di halaman login</span>
        </div>

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="d-flex flex-column gap-2">
                <div class="">
                    <input class="form-control" type="email" name="email" value="{{ old('email') }}"
                        placeholder="Masukan email" />
                    @error('email')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="">
                    <input class="form-control" type="password" name="password" placeholder="Masukan password" />
                    @error('password')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <button type="submit" class="mt-3 w-100 btn btn-primary text-white">
                Masuk
            </button>
        </form>
    </div>
</body>

</html>
