<?php
namespace App\Http\Controllers\Utama;

use App\Http\Controllers\Controller;
use App\Models\KategoriProduk;
use App\Models\LandingSection;
use App\Models\Produk;
use App\Models\Testimoni;

class LandingPageController extends Controller
{
    public function index()
    {
        $hero = LandingSection::where('section_name', 'hero')->first();
        $fitur = LandingSection::where('section_name', 'fitur')->get();
        $kategoriProduk = KategoriProduk::all();
        // Ambil kategori dari request
        $kategoriSlug = request('kategori');
        
        // Query produk dengan paginasi
        $produks = Produk::query()
            ->when($kategoriSlug, function($query) use ($kategoriSlug) {
                $query->whereHas('kategori', function($q) use ($kategoriSlug) {
                    $q->where('slug', $kategoriSlug);
                });
            })
            ->with(['gambar' => function($query) {
                $query->orderBy('urutan', 'asc');
            }])
            ->orderBy('created_at', 'desc')
            ->paginate(4); // 4 produk per halaman

        return view('tokoonline.home', compact('hero', 'fitur', 'produks', 'kategoriProduk', 'kategoriSlug'));
    }
}