<?php

namespace App\Http\Controllers\Utama;

use App\Http\Controllers\Controller;
use App\Models\Utama\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiwayatTransaksiController extends Controller
{
    public function index()
    {
        // Ambil data pesanan pengguna yang sedang login
        $pesanan = Pesanan::with(['itemPesanan', 'pembayaran'])
            ->where('pengguna_id', auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        // Kelompokkan pesanan berdasarkan status
        $pesananDiproses = $pesanan->whereIn('status', ['diproses', 'dikirim']);
        $menungguKonfirmasi = $pesanan->where('status', 'menunggu_pembayaran');
        $pesananSelesai = $pesanan->where('status', 'selesai');

        return view('tokoonline.riwayattransaksi', compact(
            'pesananDiproses',
            'menungguKonfirmasi',
            'pesananSelesai'
        ));
    }

    public function detail($id)
{
    $pesanan = Pesanan::with(['itemPesanan', 'pembayaran', 'itemPesanan.produk'])
        ->where('pengguna_id', auth::id())
        ->findOrFail($id);

    return view('tokoonline.detailriwayattransaksi', compact('pesanan'));
}
}
