<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AdminAuthController extends Controller
{
    // Menampilkan form login
    public function showLoginForm()
    {
        return view('admin.login');
    }

    // Proses login
    // app/Http/Controllers/AdminAuthController.php
    public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::guard('admin')->attempt($credentials)) {
        $request->session()->regenerate();
        
        // Pengecekan role setelah login berhasil
        if (Auth::guard('admin')->user()->role === 'admin') {
            return redirect()->intended(route('admin.dashboard'));
        }
        
        // Jika role tidak sesuai
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        return back()->with('error', 'Akses ditolak: Role tidak sesuai');
    }

    return back()->withErrors([
        'email' => 'Kredensial tidak valid',
    ])->onlyInput('email');
}
// Proses logout
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('status', 'Anda telah berhasil logout');
    }
}