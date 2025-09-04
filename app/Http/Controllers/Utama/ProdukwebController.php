<?php

namespace App\Http\Controllers\Utama;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\KategoriProduk;
use Illuminate\Http\Request;

class ProdukwebController extends Controller
{
    public function index(Request $request)
    {
        // Ambil parameter filter dari request
        $kategoriSlug = $request->get('kategori');
        $searchQuery = $request->get('search');
        $sort = $request->get('sort', 'latest');

        // Query dasar untuk produk aktif
        $query = Produk::with(['kategori', 'gambar'])
            ->where('is_aktif', true);

        // Filter berdasarkan kategori jika ada
        if ($kategoriSlug && $kategoriSlug !== 'all') {
            $query->whereHas('kategori', function($q) use ($kategoriSlug) {
                $q->where('slug', $kategoriSlug);
            });
        }

        // Filter berdasarkan pencarian jika ada
        if ($searchQuery) {
            $query->where(function($q) use ($searchQuery) {
                $q->where('nama', 'like', '%'.$searchQuery.'%')
                  ->orWhere('deskripsi', 'like', '%'.$searchQuery.'%')
                  ->orWhere('kode_sku', 'like', '%'.$searchQuery.'%');
            });
        }

        // Urutkan berdasarkan parameter sort
        switch ($sort) {
            case 'latest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'best_selling':
                $query->orderBy('terjual', 'desc');
                break;
            case 'price_asc':
                $query->orderBy('harga_jual', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('harga_jual', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        // Tetap prioritaskan produk unggulan
        $query->orderBy('is_unggulan', 'desc');

        // Paginasi hasil
        $produk = $query->paginate(12)->appends([
            'sort' => $sort,
            'kategori' => $kategoriSlug
        ]);

        // Ambil semua kategori utama untuk filter
        $kategoris = KategoriProduk::whereNull('kategori_induk_id')
            ->with(['children' => function($q) {
                $q->where('is_aktif', true);
            }])
            ->where('is_aktif', true)
            ->get();

        return view('tokoonline.produk', compact('produk', 'kategoris', 'sort'));
    }

    public function filter(Request $request)
    {
        $category = $request->get('category');
        $sort = $request->get('sort', 'latest');

        $query = Produk::with(['kategori', 'gambar'])
            ->where('is_aktif', true);

        if ($category && $category !== 'all') {
            $query->whereHas('kategori', function($q) use ($category) {
                $q->where('slug', $category);
            });
        }

        // Urutkan berdasarkan parameter sort
        switch ($sort) {
            case 'latest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'best_selling':
                $query->orderBy('terjual', 'desc');
                break;
            case 'price_asc':
                $query->orderBy('harga_jual', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('harga_jual', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $products = $query->orderBy('is_unggulan', 'desc')
            ->get()
            ->map(function($product) {
                return [
                    'id' => $product->id,
                    'nama' => $product->nama,
                    'slug' => $product->slug,
                    'tipe' => $product->tipe,
                    'stok' => $product->stok,
                    'harga_jual' => $product->harga_jual,
                    'persentase_diskon' => $product->persentase_diskon,
                    'harga_jual_after_discount' => $product->harga_jual_after_discount,
                    'has_active_discount' => $product->hasActiveDiscount(),
                    'is_unggulan' => $product->is_unggulan,
                    'kategori' => [
                        'nama' => $product->kategori->nama,
                        'slug' => $product->kategori->slug
                    ],
                    'gambar' => $product->gambar->map(function($image) {
                        return [
                            'url_gambar' => $image->url_gambar,
                            'alt_text' => $image->alt_text
                        ];
                    })->toArray()
                ];
            });

        return response()->json([
            'products' => $products
        ]);
    }

    public function show($slug)
    {
        $produk = Produk::with(['kategori', 'gambar'])
            ->where('slug', $slug)
            ->where('is_aktif', true)
            ->firstOrFail();

        // Produk terkait (dari kategori yang sama)
        $relatedProducts = Produk::with(['gambar'])
            ->where('kategori_id', $produk->kategori_id)
            ->where('id', '!=', $produk->id)
            ->where('is_aktif', true)
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return view('tokoonline.detilproduk', compact('produk', 'relatedProducts'));
    }
}
