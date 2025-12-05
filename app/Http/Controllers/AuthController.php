<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index()
    {
        return view('auth.login'); // Pastikan nanti file view login ada di folder resources/views/auth/login.blade.php
    }

    public function login(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // 2. Coba Login
        if (Auth::attempt($request->only('username', 'password'))) {
            $request->session()->regenerate();
            $role = Auth::user()->role;

            // 3. Cek Role & Redirect ke halaman masing-masing
            if ($role === 'admin') {
                return redirect()->intended('/admin/dashboard');
            } elseif ($role === 'kasir') {
                return redirect()->intended('/kasir/transaksi');
            } elseif ($role === 'pemilik') {
                return redirect()->intended('/pemilik/dashboard');
            }
        }

        // 4. Kalau gagal login
        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}