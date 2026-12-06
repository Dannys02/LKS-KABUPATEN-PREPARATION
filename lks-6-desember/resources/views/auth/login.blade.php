<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Halaman Login</title>
    @vite(['resources/css/app.css', 'resources/css/app.css'])
    <style>
        .card {
            max-width: 100%;
            width: 400px;
        }
    </style>
</head>

<body class="d-flex min-vh-100 justify-content-center align-items-center">
    <form action={{ route('login') }} method="POST">
        @csrf

        <div class="card p-4 shadow-lg border-0 rounded-3 d-flex flex-column gap-4">
            <div class="text-center">
                <h2 class="text-primary fw-bold ">EventEger</h2>
                <p class="text-muted">Selamat datang dihalaman login</p>
            </div>
            @error('email')
                <span class="mb-0 text-danger alert alert-danger">{{ $message }}</span>
            @enderror
            <input class="form-control" type="email" name="email" value="{{ old('email') }}"
                placeholder="masukan email" />
            <input class="form-control" type="password" name="password" value="{{ old('password') }}"
                placeholder="masukan password" />
            @error('password')
                <span class="text-danger alert alert-danger">{{ $message }}</span>
            @enderror

            <button type="submit" class="btn btn-primary primary-text">
                Masuk
            </button>
        </div>
    </form>
</body>

</html>
