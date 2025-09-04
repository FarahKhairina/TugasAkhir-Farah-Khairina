<?php

namespace App\Http\Controllers\Utama;

use App\Http\Controllers\Controller;
use App\Models\Utama\Pesanan;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PDF;

class PesananController extends Controller
{
    public function konfirmasi($kode_pesanan)
    {
        $pesanan = Pesanan::where('kode_pesanan', $kode_pesanan)
            ->where('pengguna_id', Auth::id())
            ->with(['itemPesanan', 'pengguna', 'pembayaran','produk','detilpengguna'])
            ->firstOrFail();

        return view('tokoonline.konfirmasi', compact('pesanan'));
    }

    public function status($kode_pesanan)
    {
        $pesanan = Pesanan::where('kode_pesanan', $kode_pesanan)
            ->where('pengguna_id', Auth::id())
            ->with(['itemPesanan.produk', 'pengguna', 'pembayaran', 'pengiriman'])
            ->firstOrFail();

        return view('tokoonline.status', compact('pesanan'));
    }

    public function selesai($kode_pesanan, Request $request)
    {
        $pesanan = Pesanan::where('kode_pesanan', $kode_pesanan)
            ->where('pengguna_id', Auth::id())
            ->firstOrFail();

        // Pastikan status pesanan adalah dikirim
        if ($pesanan->status !== 'dikirim') {
            return back()->with('error', 'Pesanan belum dikirim atau sudah selesai.');
        }

        // Update status pesanan menjadi selesai
        $pesanan->status = 'selesai';
        $pesanan->waktu_selesai = now();
        $pesanan->save();

        return back()->with('success', 'Pesanan telah berhasil dikonfirmasi sebagai selesai.');
    }

    public function invoice($kode_pesanan)
    {
        $pesanan = Pesanan::where('kode_pesanan', $kode_pesanan)
            ->where('pengguna_id', Auth::id())
            ->with(['items.produk', 'pengguna', 'pembayaran'])
            ->firstOrFail();

      //  $pdf = PDF::loadView('tokoonline.invoice', compact('pesanan'));
      //  return $pdf->stream('invoice-' . $kode_pesanan . '.pdf');
    }

    public function showStatus($kode_pesanan)
{
    $pesanan = Pesanan::where('kode_pesanan', $kode_pesanan)
        ->where('pengguna_id', Auth::id())
        ->with(['items', 'pembayaran'])
        ->firstOrFail();

    return view('tokoonline.status', compact('pesanan'));
}
}