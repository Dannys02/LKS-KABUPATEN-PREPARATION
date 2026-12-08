<!DOCTYPE html>
<html>

<head>
    @vite(['resources/css/app.css'])
    <title>Halaman Login</title>
    <style>
        .card {
            max-width: 100%;
            width: 360px;
        }
    </style>
</head>

<body class="min-vh-100 d-flex align-items-center justify-content-center">
    <div class="card shadow-lg rounded-4 p-4 border-0">
        <div class="mb-3 text-center">
            <h2 class="text-primary fw-bold">RentalApp</h2>
            <span class="text-muted">Selamat datang di halaman login</span>
        </div>

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="d-flex flex-column gap-2">
                <div class="form-group">
                    <input class="form-control" type="email" name="email" placeholder="Masukan email"
                        value="{{ old('email') }}" />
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

            <button type="submit" class="mt-3 btn btn-primary w-100 text-white">
                Masuk
            </button>
        </form>

    </div>
</body>

</html>
