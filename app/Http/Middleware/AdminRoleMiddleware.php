<?php

// app/Http/Middleware/CheckAdminRole.php
// app/Http/Middleware/CheckAdminRole.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class AdminRoleMiddleware
{
    public function handle($request, Closure $next)
    {
        // Jika belum login, lanjutkan (biarkan middleware auth menangani)
        if (!Auth::guard('admin')->check()) {
            return $next($request);
        }

        // Jika sudah login tapi bukan admin
        if (Auth::guard('admin')->user()->role !== 'admin') {
            Auth::guard('admin')->logout();
            return redirect()->route('admin.login')
                ->with('error', 'Anda tidak memiliki hak akses halaman ini');
        }

        return $next($request);
    }
}