<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Halaman depan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .card {
            max-width: 100%;
            width: 390px;
        }
    </style>
</head>

<body class="min-vh-100 d-flex justify-content-center align-items-center">
    <div class="card shadow-lg border-0 rounded-4 p-4">
        <div class="text-center mb-3">
            <h2 class="text-primary fs-4 fw-bold">
                RentalApp
            </h2>
            <span class="text-muted">
                Selamat datang dihalaman login
            </span>
        </div>

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="d-flex flex-column gap-2">
                <div class="form-group">
                    <input class="form-control" type="email" name="email" value="{{ old('email') }}"
                        placeholder="Masukan email" />
                    @error('email')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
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
