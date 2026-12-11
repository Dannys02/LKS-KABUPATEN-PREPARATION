@extends('auth.layouts.app')

@section('auth-content')
    <h2>Login</h2>
    <form action="{{ route('login') }}" method="POST">
        @csrf
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email">
        @error('email')
            <span>{{ $message }}</span>
        @enderror
        
        <input type="password" name="password" placeholder="Password">
        @error('password')
            <span>{{ $message }}</span>
        @enderror

        <button type="submit">Login</button>
    </form>
@endsection
