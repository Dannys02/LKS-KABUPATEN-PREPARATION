<!DOCTYPE html>
<html>

<head>
    @vite(['resources/css/app.css'])
    <style>
        .card {
            max-width: 100%;
            width: 390px;
        }
    </style>
</head>

<body class="min-vh-100 d-flex justify-content-center align-items-center">
    <div class="card shadow-lg shadow border border-0 bg-white rounded-5 p-4">
        <div class="text-center mb-3">
            <h2 class="text-primary fs-3">RentalApp</h2>
            <span class="text-muted">Selamat datang di halaman login</span>
        </div>

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="d-flex flex-column gap-2 mb-3">
                <div>
                    <input class="form-control" type="email" name="email" value="{{ old('email') }}"
                        placeholder="Masukan email" />
                    @error('email')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <input class="form-control" type="password" name="password" placeholder="Masukan password" />

                    @error('password')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <button class="w-100 btn btn-primary text-white" type="submit">
                Masuk
            </button>
        </form>
    </div>
</body>

</html>
