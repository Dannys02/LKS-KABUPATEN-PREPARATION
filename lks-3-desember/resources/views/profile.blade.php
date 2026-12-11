@extends('layouts.app')

@section('content')
<h2 class="mb-3">Pengaturan anda</h2>
<div class="">
    <form class="form-control mb-3" action="{{ route('profile.email') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3 mt-3">
            <label class="form-label">Email anda</label>
            <input type="email" value="{{ old('email', $user->email) }}" class="form-control" name="email" />
            @error('email')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Password anda</label>
            <input type="password" class="form-control" name="password" />
            @error('password')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="mb-3 btn btn-primary">
            Ubah password
        </button>
    </form>

    <form class="form-control" action="{{ route('profile.password') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3 mt-3">
            <label class="form-label">Password saat ini</label>
            <input type="password" class="form-control" name="current_password" />
            @error('current_password')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Password baru</label>
            <input type="password" class="form-control" name="password" />
            @error('password')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Konfirmasi password baru</label>
            <input type="password" class="form-control" name="password_confirmation" />
            @error('password_confirmation')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="mb-3 btn btn-primary">
            Ubah email
        </button>
    </form>
</div>
@endsection