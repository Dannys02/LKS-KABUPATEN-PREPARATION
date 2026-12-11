<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended('/products');
    }

    public function login(Request $request)
    {
        $credentials = $request->only(['email', 'password']);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/products');
        }

        return back()->withErrors(['email' => 'Email atau password salah']);
    }

    public function profile()
    {
        $user = Auth::user();
        return view('profile', compact('user'));
    }

    public function updateEmail(Request $request)
    {
        /** @var \App\Models\User $user */
        $validated = $request->validate([
            'email' => 'required|email|unique:users,email,' . $request->user()->id,
            'password' => 'required|min:8'
        ]);

        $user = $request->user();

        if (!Hash::check($validated['password'], $user->password)) {
            return back()->withErrors([
                'password' => 'Password anda salah'
            ]);
        }

        $user->update([
            'email' => $validated['email'],
        ]);

        return redirect()->back()->with('success', 'Berhasil memperbarui email');
    }

    public function updatePassword(Request $request) {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $validated = $request->validate([
            'current_password' => 'required|min:8|current_password',
            'password' => 'required|min:8|confirmed',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->back()->with('error', 'Berhasil memperbarui password');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Berhasil logout');
    }
}
