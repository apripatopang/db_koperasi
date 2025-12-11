<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;  

class AuthController extends Controller
{
    // tampilkan form login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // proses login
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // ==== LOGIN SEDERHANA (TANPA DATABASE) ====
        // kamu bisa ganti 'admin' dan '12345' sesuai keinginan
        $benarUsername = 'admin';
        $benarPassword = 'admin1';

        if ($request->username !== $benarUsername || $request->password !== $benarPassword) {
            return back()->with('error', 'Username atau password salah.');
        }

        // simpan status login di session
        $request->session()->put('is_admin', true);
        $request->session()->put('admin_name', 'Admin Koperasi');

        return redirect()->route('beranda');
    }

    // proses logout
     public function logout(Request $request)
{
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');   // balik ke form login
}
}
