<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    /**
     * Menampilkan daftar pelanggan
     */
    public function index()
    {
        $pelanggan = Pelanggan::with('pengguna')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.pelanggan', compact('pelanggan'));
    }
    
}