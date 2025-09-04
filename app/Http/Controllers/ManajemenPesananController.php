<?php

namespace App\Http\Controllers;

use App\Models\Utama\Pesanan;
use Illuminate\Http\Request;

class ManajemenPesananController extends Controller
{
    /**
     * Menampilkan daftar pesanan atau detail pesanan
     */
    public function index(Request $request)
    {
        // Jika ada parameter detail, tampilkan detail pesanan
        if ($request->has('detail')) {
            $detailPesanan = Pesanan::with(['pengguna', 'itemPesanan.produk', 'pembayaran'])
                ->findOrFail($request->detail);

            return view('admin.manajemenpesanan', [
                'detailPesanan' => $detailPesanan
            ]);
        }

        // Query dasar untuk daftar pesanan
        $query = Pesanan::with(['pengguna'])
            ->orderBy('created_at', 'desc');

        // Filter berdasarkan status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Pencarian
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('kode_pesanan', 'like', "%{$request->search}%")
                  ->orWhereHas('pengguna', function($q) use ($request) {
                      $q->where('nama', 'like', "%{$request->search}%")
                        ->orWhere('email', 'like', "%{$request->search}%");
                  });
            });
        }

        // Paginasi
        $pesanan = $query->paginate(10);

        return view('admin.manajemenpesanan', [
            'pesanan' => $pesanan
        ]);
    }

    /**
     * Mengupdate status pesanan
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu_pembayaran,diproses,dikirim,selesai,dibatalkan'
        ]);

        $pesanan = Pesanan::findOrFail($id);
        $pesanan->status = $request->status;

        // Update timestamp sesuai status
        switch ($request->status) {
            case 'diproses':
                $pesanan->waktu_pembayaran = now();
                break;
            case 'dikirim':
                $pesanan->waktu_pengiriman = now();
                break;
            case 'selesai':
                $pesanan->waktu_selesai = now();
                break;
        }

        $pesanan->save();

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui');
    }
    public function showInvoice($id)
    {
        //return view ('admin.invoice');
        $order = Pesanan::with(['itemPesanan', 'pengguna', 'detilpengguna', 'pembayaran'])->findOrFail($id);
        return view('admin.invoice', compact('order'));
    }
}
