<?php

namespace App\Http\Controllers\Utama;

use App\Http\Controllers\Controller;
use App\Models\Utama\Keranjang;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KeranjangController extends Controller
{
    public function index()
    {
        $keranjang = Keranjang::with('produk')
            ->where('pengguna_id', Auth::id())
            ->get();

        $total = $keranjang->sum('subtotal');

        return view('tokoonline.keranjang', compact('keranjang', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $produk = Produk::findOrFail($request->produk_id);

        // Validasi stok
        if ($request->quantity > $produk->stok) {
            return back()->with('error', 'Jumlah melebihi stok yang tersedia');
        }

        // Cek apakah produk sudah ada di keranjang
        $existingItem = Keranjang::where('pengguna_id', Auth::id())
            ->where('produk_id', $produk->id)
            ->first();

        if ($existingItem) {
            // Update jumlah jika produk sudah ada
            $newQuantity = $existingItem->jumlah + $request->quantity;
            
            // Validasi stok untuk update
            if ($newQuantity > $produk->stok) {
                return back()->with('error', 'Jumlah melebihi stok yang tersedia');
            }

            $existingItem->update([
                'jumlah' => $newQuantity
            ]);
        } else {
            // Tambahkan produk baru ke keranjang
            Keranjang::create([
                'pengguna_id' => Auth::id(),
                'produk_id' => $produk->id,
                'nama_produk' => $produk->nama,
                'harga_produk' => $produk->harga_jual,
                'harga_diskon' => $produk->hasActiveDiscount() ? $produk->harga_jual_after_discount : null,
                'gambar_produk' => $produk->gambar->first()->url_gambar ?? null,
                'jumlah' => $request->quantity,
                'expires_at' => now()->addDays(3)
            ]);
        }

        return redirect()->route('tokoonline.keranjang')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $item = Keranjang::where('pengguna_id', Auth::id())
            ->findOrFail($id);

        // Validasi stok
        $produk = $item->produk;
        if ($request->quantity > $produk->stok) {
            return back()->with('error', 'Jumlah melebihi stok yang tersedia');
        }

        $item->update([
            'jumlah' => $request->quantity
        ]);

        return redirect()->route('tokoonline.keranjang')
            ->with('success', 'Keranjang berhasil diperbarui');
    }

    public function destroy($id)
    {
        $item = Keranjang::where('pengguna_id', Auth::id())
            ->findOrFail($id);

        $item->delete();

        return redirect()->route('tokoonline.keranjang')
            ->with('success', 'Produk berhasil dihapus dari keranjang');
    }
}