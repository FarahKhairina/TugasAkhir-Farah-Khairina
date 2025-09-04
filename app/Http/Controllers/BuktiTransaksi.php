<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Utama\Pembayaran;
use App\Models\Utama\Pesanan;

class BuktiTransaksi extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');
        
        $query = Pembayaran::with(['pesanan', 'pesanan.pengguna'])
            ->orderBy('created_at', 'desc');
            
        if ($search) {
            $query->whereHas('pesanan', function($q) use ($search) {
                $q->where('kode_pesanan', 'like', '%'.$search.'%');
            });
        }
        
        if ($status) {
            $query->where('status', $status);
        }
        
        $pembayarans = $query->paginate(10);
        
        return view('admin.buktitransaksi', compact('pembayarans'));
    }
    
    public function verify(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'reject_reason' => 'required_if:action,reject'
        ]);
        
        $pembayaran = Pembayaran::findOrFail($id);
        
        if ($request->action == 'approve') {
            $pembayaran->status = 'terverifikasi';
            $message = 'Pembayaran berhasil diverifikasi';
            
            // Update status pesanan juga jika perlu
            Pesanan::where('id', $pembayaran->pesanan_id)
                ->update(['status' => 'diproses']);
        } else {
            $pembayaran->status = 'ditolak';
            $pembayaran->alasan_penolakan = $request->reject_reason;
            $message = 'Pembayaran telah ditolak';
        }
        
        $pembayaran->save();
        
        return redirect()->back()->with('success', $message);
    }
}