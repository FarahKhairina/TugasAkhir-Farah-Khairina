<?php

namespace App\Http\Controllers;

use App\Models\Diskon;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DiskonController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'all');
        
        $query = Diskon::with('produk')->latest();
        
        switch ($filter) {
            case 'active':
                $query->active();
                break;
            case 'upcoming':
                $query->upcoming();
                break;
            case 'expired':
                $query->expired();
                break;
        }
        
        $diskon = $query->paginate(10);
        $produk = Produk::all();
        
        return view('admin.diskon', compact('diskon', 'produk', 'filter'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'persentase_diskon' => 'required|numeric|min:1|max:100',
            'tanggal_mulai_diskon' => 'required|date|after_or_equal:now',
            'tanggal_berakhir_diskon' => 'required|date|after:tanggal_mulai_diskon'
        ]);

        DB::transaction(function() use ($validated) {
            $diskon = Diskon::create($validated);
            $diskon->produk->update([
                'persentase_diskon' => $validated['persentase_diskon'],
                'tanggal_mulai_diskon' => $validated['tanggal_mulai_diskon'],
                'tanggal_berakhir_diskon' => $validated['tanggal_berakhir_diskon']
            ]);
        });

        return redirect()->route('admin.diskon.index')
            ->with('success', 'Diskon berhasil ditambahkan');
    }

    public function update(Request $request, Diskon $diskon)
    {
        $validated = $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'persentase_diskon' => 'required|numeric|min:1|max:100',
            'tanggal_mulai_diskon' => 'required|date',
            'tanggal_berakhir_diskon' => 'required|date|after:tanggal_mulai_diskon'
        ]);

        DB::transaction(function() use ($validated, $diskon) {
            $diskon->update($validated);
            $diskon->produk->update([
                'persentase_diskon' => $validated['persentase_diskon'],
                'tanggal_mulai_diskon' => $validated['tanggal_mulai_diskon'],
                'tanggal_berakhir_diskon' => $validated['tanggal_berakhir_diskon']
            ]);
        });

        return redirect()->route('admin.diskon.index')
            ->with('success', 'Diskon berhasil diperbarui');
    }

    public function destroy(Diskon $diskon)
    {
        DB::transaction(function() use ($diskon) {
            $diskon->produk->update([
                'persentase_diskon' => 0,
                'tanggal_mulai_diskon' => null,
                'tanggal_berakhir_diskon' => null
            ]);
            $diskon->delete();
        });

        return redirect()->route('admin.diskon.index')
            ->with('success', 'Diskon berhasil dihapus');
    }
}