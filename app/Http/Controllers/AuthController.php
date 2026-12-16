<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // Menampilkan halaman Login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memproses Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($credentials)) {
            return back()->withErrors([
                'email' => 'Email atau password yang kamu masukkan salah.',
            ])->onlyInput('email');
        }

        $user = Auth::user();

        // Hanya pelanggan yang boleh masuk ke area customer
        if ($user->role_akses !== 'pembeli') {
            Auth::logout();
            $request->session()->regenerate();

            return back()->withErrors([
                'email' => 'Akun ini tidak memiliki akses pelanggan.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('home'))
            ->with('success', 'Berhasil login. Selamat datang di StepUp!');
    }

    // Menampilkan halaman Register
    public function showRegister(Request $request)
    {
        // Menyimpan tujuan Checkout jika Register dibuka dari pop-up
        if ($request->query('checkout') == '1') {
            $request->session()->put(
                'url.intended',
                route('checkout')
            );
        }

        return view('auth.register');
    }

    // Memproses Register
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role_akses' => 'pembeli',
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->intended(route('home'))
            ->with('success', 'Akun berhasil dibuat. Selamat datang di StepUp!');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Kamu berhasil logout.');
    }
}