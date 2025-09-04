<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\KategoriProduk;
use App\Models\GambarProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produk = Produk::with(['kategori', 'gambarProduk'])->whereNull('deleted_at')->latest()->paginate(10);
        $kategoriProduk = KategoriProduk::all();
        
        return view('admin.produk', compact('produk', 'kategoriProduk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoriProduk = KategoriProduk::all();
        return view('admin.produk', compact('kategoriProduk'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kode_sku' => 'required|string|max:50|unique:produk',
            'slug' => 'required|string|unique:produk',
            'tipe' => 'required|in:fisik,digital',
            'kategori_id' => 'required|exists:kategori_produk,id',
            'stok' => 'required|integer|min:0',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'berat' => 'nullable|numeric|min:0',
            'dimensi' => 'nullable|string|max:50',
            'gambar_utama' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'gambar_tambahan.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'gambar_tambahan' => 'max:5',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['nama']);
        }

        $produk = Produk::create($validated);

        // Buat folder khusus untuk produk ini
        $folder = 'produk_images/' . $produk->id;
        Storage::disk('public')->makeDirectory($folder);

        // Handle gambar utama
        if ($request->hasFile('gambar_utama')) {
            $path = $request->file('gambar_utama')->store($folder, 'public');
            $produk->gambarProduk()->create([
                'url_gambar' => $path,
                'is_utama' => true,
                'alt_text' => $validated['nama']
            ]);
        }

        // Handle gambar tambahan
        if ($request->hasFile('gambar_tambahan')) {
            foreach ($request->file('gambar_tambahan') as $gambar) {
                $path = $gambar->store($folder, 'public');
                $produk->gambarProduk()->create([
                    'url_gambar' => $path,
                    'is_utama' => false,
                    'alt_text' => $validated['nama']
                ]);
            }
        }

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produk $produk)
    {
        $produkList = Produk::with(['kategori', 'gambarProduk'])->whereNull('deleted_at')->latest()->paginate(10);
        $kategoriProduk = KategoriProduk::all();
        
        return view('admin.produk', [
            'produk' => $produkList,
            'kategoriProduk' => $kategoriProduk,
            'produkEdit' => $produk
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produk $produk)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kode_sku' => 'required|string|max:50|unique:produk,kode_sku,'.$produk->id,
            'slug' => 'required|string|unique:produk,slug,'.$produk->id,
            'tipe' => 'required|in:fisik,digital',
            'kategori_id' => 'required|exists:kategori_produk,id',
            'stok' => 'required|integer|min:0',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'berat' => 'nullable|numeric|min:0',
            'dimensi' => 'nullable|string|max:50',
            'gambar_utama' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'gambar_tambahan.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'gambar_tambahan' => 'max:5',
        ]);

        $produk->update($validated);

        // Folder khusus untuk produk ini
        $folder = 'produk_images/' . $produk->id;

        // Handle gambar utama
        if ($request->hasFile('gambar_utama')) {
            // Hapus gambar utama lama jika ada
            $gambarUtamaLama = $produk->gambarProduk()->where('is_utama', true)->first();
            if ($gambarUtamaLama) {
                Storage::disk('public')->delete($gambarUtamaLama->url_gambar);
                $gambarUtamaLama->delete();
            }

            $path = $request->file('gambar_utama')->store($folder, 'public');
            $produk->gambarProduk()->create([
                'url_gambar' => $path,
                'is_utama' => true,
                'alt_text' => $validated['nama']
            ]);
        }

        // Handle gambar tambahan
        if ($request->hasFile('gambar_tambahan')) {
            foreach ($request->file('gambar_tambahan') as $gambar) {
                $path = $gambar->store($folder, 'public');
                $produk->gambarProduk()->create([
                    'url_gambar' => $path,
                    'is_utama' => false,
                    'alt_text' => $validated['nama']
                ]);
            }
        }

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produk $produk)
    {
        // Hapus semua gambar terkait
        foreach ($produk->gambarProduk as $gambar) {
            Storage::disk('public')->delete($gambar->url_gambar);
            $gambar->delete();
        }

        // Hapus folder produk
        $folder = 'produk_images/' . $produk->id;
        if (Storage::disk('public')->exists($folder)) {
            Storage::disk('public')->deleteDirectory($folder);
        }

        $produk->delete();

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil dihapus');
    }

    /**
     * Remove the specified image from product.
     */
    public function hapusGambar(Produk $produk, $gambarId)
    {
        $gambar = $produk->gambarProduk()->findOrFail($gambarId);
        
        // Hapus file dari storage
        Storage::disk('public')->delete($gambar->url_gambar);
        
        // Hapus record dari database
        $gambar->delete();
        
        return back()->with('success', 'Gambar berhasil dihapus');
    }

    /**
     * Restore the specified trashed resource.
     */
    public function restore($id)
    {
        $produk = Produk::onlyTrashed()->findOrFail($id);
        $produk->restore();

        return redirect()->route('admin.produk.trash')
            ->with('success', 'Produk berhasil dipulihkan');
    }

    /**
     * Search for products.
     */
    public function search(Request $request)
    {
        $search = $request->input('search');
        
        $produk = Produk::where('nama', 'like', "%$search%")
            ->orWhere('kode_sku', 'like', "%$search%")
            ->orWhere('deskripsi', 'like', "%$search%")
            ->paginate(10);
            
        return view('admin.produk', compact('produk'));
    }
}