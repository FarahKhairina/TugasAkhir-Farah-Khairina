<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class StokController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $produk = Produk::with('kategori')
            ->when($search, function ($query, $search) {
                return $query->where('nama', 'like', "%{$search}%")
                    ->orWhere('kode_sku', 'like', "%{$search}%");
            })
            ->paginate(10);

        return view('admin.manajemenstok', compact('produk'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        $produk = Produk::findOrFail($request->produk_id);
        $produk->stok += $request->jumlah;
        $produk->save();

        return redirect()->route('admin.stok.index')
            ->with('success', 'Stok berhasil ditambahkan');
    }
}