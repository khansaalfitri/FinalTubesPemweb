<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. username dan password wajib diisi
        $data = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // 2. cocokkan dengan tabel users
        if (! Auth::attempt($data)) {
            return back()->withErrors(['username' => 'Username atau password salah.']);
        }

        // 3. buat session baru, lalu masuk dashboard
        $request->session()->regenerate();
        return redirect('/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}