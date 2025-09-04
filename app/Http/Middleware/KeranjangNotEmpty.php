<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KeranjangNotEmpty
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $count = \App\Models\utama\Keranjang::where('pengguna_id', Auth::id())->count();
            
            if ($count === 0) {
                return redirect()->route('keranjang.index')->with('error', 'Keranjang belanja Anda kosong.');
            }
        }
        
        return $next($request);
    }
}