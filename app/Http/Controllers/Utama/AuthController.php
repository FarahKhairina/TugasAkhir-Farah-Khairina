<?php

namespace App\Http\Controllers\Utama;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // Menampilkan form registrasi
    public function showRegistrationForm()
    {
        return view('tokoonline.registrasi');
    }

    // Proses registrasi
    public function register(Request $request)
    {
        // Validasi data
        $validator = Validator::make($request->all(), [
        'nama' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
    ], [
        'nama.required' => 'Nama lengkap wajib diisi',
        'email.required' => 'Alamat email wajib diisi',
        'email.email' => 'Format email tidak valid',
        'email.unique' => 'Email ini sudah terdaftar',
        'password.required' => 'Password wajib diisi',
        'password.min' => 'Password minimal 8 karakter',
        'password.confirmed' => 'Konfirmasi password tidak cocok',
    ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Buat user baru
        $user = User::create([
            'nama' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'customer', // Default role untuk pelanggan
        ]);

        // Login otomatis setelah registrasi (opsional)
        // auth()->login($user);

        return redirect()->route('login')->with('success', 'Registration successful! Please login.');
    }

    public function showLoginForm()
        {
            return view('tokoonline.login');
        }

        public function login(Request $request)
        {
            $credentials = $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ], [
                'email.required' => 'Email wajib diisi',
                'email.email' => 'Format email tidak valid',
                'password.required' => 'Password wajib diisi',
            ]);

            if (Auth::attempt($credentials, $request->rememberMe)) {
                $request->session()->regenerate();

                return redirect()->intended(route('beranda'))->with('success', 'Login berhasil!');
            }

            return back()->withErrors([
                'email' => 'Email atau password salah',
            ])->onlyInput('email');
        }
        public function logout(Request $request)
{
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('beranda')
           ->with('success', 'Anda telah logout');
}

}
