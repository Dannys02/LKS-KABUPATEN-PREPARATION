@extends('auth.layouts.app')

@section('auth-content')
    <h2>Register</h2>
    <form action={{ route('register') }} method="POST">
        <input type="text" name="name" value="{{ old('name') }}" placeholder="Name">
        @error('name')
            <span>{{ $message }}</span>
        @enderror
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email">
        @error('email')
            <span>{{ $message }}</span>
        @enderror
        <input type="password" name="password" placeholder="Password">
        @error('password')
            <span>{{ $message }}</span>
        @enderror
        <input type="password" name="password_confirmation" placeholder="Konfirmasi password">
        @error('password_confirmation')
            <span>{{ $message }}</span>
        @enderror

        <button type="submit">Register</button>
    </form>
@endsection
