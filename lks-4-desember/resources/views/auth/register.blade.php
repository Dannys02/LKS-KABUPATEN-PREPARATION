<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Register</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}" />
    <style>
        .login-card {
            width: 100%;
            max-width: 450px;
            border: 0;
            border-radius: 16px;
        }
    </style>
</head>

<body>
    <div class="container min-vh-100 d-flex justify-content-center align-items-center">
        <div class="card login-card shadow-lg">
            <div class="card-body p-4 p-md-5">

                <div class="text-center mb-4">
                    <h3 class="fw-bold text-primary">Rental App</h3>
                    <p class="text-muted">Selamat datang di pendaftaran</p>
                </div>

                <form action="{{ route('register') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="name">Nama:</label>
                        <input type="name" name="name" value="{{ old('name') }}" placeholder="Masukan nama"
                            class="form-control form-control-md" />
                        @error('name')
                            <span class="text-danger fs-6">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="email">Email:</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukan email"
                            class="form-control form-control-md" />
                        @error('email')
                            <span class="text-danger fs-6">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="password">Password:</label>
                        <input type="password" name="password" placeholder="Masukan password"
                            class="form-control form-control-md" />
                        @error('password')
                            <span class="text-danger fs-6">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="password_confirmation">Konfirmasi password:</label>
                        <input type="password" name="password_confirmation" placeholder="Konfirmasi password"
                            class="form-control form-control-md" />
                        @error('password_confirmation')
                            <span class="text-danger fs-6">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Masuk
                    </button>
                </form>

                <div class="mt-3 text-center small">
                    <span class="text-muted">Ada akun?</span> <a href="{{ route('login') }}">Login
                        sekarang</a>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
