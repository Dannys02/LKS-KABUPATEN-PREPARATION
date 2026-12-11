<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Halaman register</title>
    @vite(['resources/css/app.css', 'resources/js/app.js']);
    <style>
        .card {
            max-width: 100%;
            width: 420px;
        }
    </style>
</head>

<body>
    <div class="container-fluid min-vh-100 d-flex justify-content-center align-items-center">
        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="card d-flex flex-column gap-3 p-4 rounded rounded-3 shadow shadow-xl border border-0">
                <div class="d-flex flex-column align-items-center">
                    <h3 class="fw-bold text-primary">RentalApp</h3>
                    <span class="text-muted">Selamat datang di halaman daftar</span>
                </div>

                <div class="form-group">
                    <label class="form-label" for="">Nama:</label>
                    <input class="form-control" type="text" name="name" value="{{ old('name') }}"
                        placeholder="Contoh: David gadjet" />
                    @error('name')
                        <span class="text-danger fs-6">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="">Email:</label>
                    <input class="form-control" type="email" name="email" value="{{ old('email') }}"
                        placeholder="Contoh: David gadjet" />
                    @error('email')
                        <span class="text-danger fs-6">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="">Password:</label>
                    <input class="form-control" type="password" name="password" placeholder="sandi anda" />
                    @error('password')
                        <span class="text-danger fs-6">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="">Konfirmasi password:</label>
                    <input class="form-control" type="password" name="password_confirmation"
                        placeholder="konfirmasi sandi anda" />
                    @error('password_confirmation')
                        <span class="text-danger fs-6">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary text-white">
                    Daftarkan
                </button>
            </div>
        </form>


    </div>
</body>

</html>
