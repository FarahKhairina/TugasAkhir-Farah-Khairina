<?php
namespace App\Http\Controllers;

use App\Models\KategoriProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriProdukController extends Controller
{
    public function index()
    {
       $kategoris = KategoriProduk::with(['parent', 'children'])
        ->whereNull('kategori_induk_id')
        ->orderBy('id', 'asc')
        ->get();
         //dd($kategoris);

        $allKategoris = KategoriProduk::all();
        $kategori = new KategoriProduk();

        return view('admin.kategoriproduk', compact('kategoris', 'allKategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100|unique:kategori_produk,nama',
            'deskripsi' => 'nullable|string',
            'kategori_induk_id' => 'nullable|exists:kategori_produk,id',
            'is_aktif' => 'boolean'
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($data['nama']);
        $data['is_aktif'] = $request->has('is_aktif') ? 1 : 0;
        
        KategoriProduk::create($data);

        return redirect()->route('admin.kategori-produk.index')
            ->with('success', 'Kategori produk berhasil ditambahkan');
    }

    public function edit($id)
    {
        $kategoris = KategoriProduk::with('parent')
            ->whereNull('kategori_induk_id')
            ->with(['children' => function($query) {
                $query->orderBy('nama', 'asc');
            }])
            ->orderBy('nama', 'asc')
            ->get();

        $allKategoris = KategoriProduk::where('id', '!=', $id)->get();
        $kategori = KategoriProduk::findOrFail($id);

        return view('admin.kategoriproduk', compact('kategoris', 'allKategoris', 'kategori'))
            ->with('form_mode', 'edit');
    }

    public function update(Request $request, $id)
    {
        $kategori = KategoriProduk::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:100|unique:kategori_produk,nama,'.$id,
            'deskripsi' => 'nullable|string',
            'kategori_induk_id' => 'nullable|exists:kategori_produk,id',
            'is_aktif' => 'boolean'
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($data['nama']);
        $data['is_aktif'] = $request->has('is_aktif') ? 1 : 0;
        
        // Cek agar tidak menjadikan diri sendiri sebagai induk
        if ($data['kategori_induk_id'] == $id) {
            return redirect()->back()
                ->with('error', 'Tidak bisa menjadikan kategori ini sebagai induk dirinya sendiri')
                ->withInput()
                ->with('form_mode', 'edit');
        }

        $kategori->update($data);

        return redirect()->route('admin.kategori-produk.index')
            ->with('success', 'Kategori produk berhasil diperbarui');
    }

    public function destroy($id)
    {
        $kategori = KategoriProduk::findOrFail($id);
        
        if ($kategori->children()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Tidak dapat menghapus kategori yang memiliki sub-kategori');
        }
        
        if ($kategori->products()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Tidak dapat menghapus kategori yang memiliki produk');
        }

        $kategori->delete();

        return redirect()->route('admin.kategori-produk.index')
            ->with('success', 'Kategori produk berhasil dihapus');
    }

    // AJAX Methods
    public function getParentCategories()
    {
        return response()->json(
            KategoriProduk::whereNull('kategori_induk_id')
                ->orderBy('nama', 'asc')
                ->get()
        );
    }

    public function getChildCategories($id)
    {
        return response()->json(
            KategoriProduk::where('kategori_induk_id', $id)
                ->orderBy('nama', 'asc')
                ->get()
        );
    }
}