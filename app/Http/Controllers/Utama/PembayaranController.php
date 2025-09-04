<?php

namespace App\Http\Controllers\Utama;

use App\Http\Controllers\Controller;
use App\Models\Utama\Pembayaran;
use App\Models\Utama\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PembayaranController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'kode_pesanan' => 'required|exists:pesanan,kode_pesanan',
            'bukti_pembayaran' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'nama_pengirim' => 'required_if:metode_pembayaran,e_wallet|string|max:255',
            'e_wallet' => 'required_if:metode_pembayaran,e_wallet|string|max:50',
            'nomor_hp' => 'required_if:metode_pembayaran,e_wallet|string|max:20',
        ]);

        $pesanan = Pesanan::where('kode_pesanan', $request->kode_pesanan)
            ->where('pengguna_id', Auth::id())
            ->firstOrFail();

        // Upload bukti pembayaran
        $file = $request->file('bukti_pembayaran');
        $fileName = 'payment_' . time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $filePath = $file->storeAs('bukti_pembayaran', $fileName, 'public');

        // Simpan data pembayaran
        $pembayaran = Pembayaran::create([
            'pesanan_id' => $pesanan->id,
            'kode_pembayaran' => 'PAY-' . Str::upper(Str::random(10)),
            'metode' => $pesanan->metode_pembayaran,
            'jumlah' => $pesanan->total_akhir,
            'status' => 'pending',
            'bukti_pembayaran' => $filePath,
            'data_response' => $pesanan->metode_pembayaran == 'e_wallet' ? [
                'nama_pengirim' => $request->nama_pengirim,
                'e_wallet' => $request->e_wallet,
                'nomor_hp' => $request->nomor_hp,
            ] : null,
        ]);

        // Update status pesanan
        $pesanan->update([
            'status' => 'diproses',
            'waktu_pembayaran' => now(),
        ]);

        return redirect()->route('pesanan.konfirmasi', $pesanan->kode_pesanan)
            ->with('success', 'Bukti pembayaran berhasil diupload. Menunggu verifikasi admin.');
    }
}