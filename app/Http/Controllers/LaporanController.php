<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Utama\Pesanan;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pesanan::query();
        
        // Filter tanggal
        if ($request->has(['start_date', 'end_date'])) {
            $query->whereBetween('created_at', [
                Carbon::parse($request->start_date)->startOfDay(),
                Carbon::parse($request->end_date)->endOfDay()
            ]);
        } else {
            // Default: 1 bulan terakhir
            $query->whereBetween('created_at', [
                now()->subMonth()->startOfDay(),
                now()->endOfDay()
            ]);
        }
        
        // Filter status
        if ($request->status && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }
        
        $transaksi = $query->orderBy('created_at', 'desc')->paginate(10);
        
        // Hitung total
        $totalTransaksi = $transaksi->total();
        $totalPendapatan = $query->sum('total_akhir');
        $hasFilter = $request->has(['start_date', 'end_date', 'status']);
        
        return view('admin.laporan', compact(
            'transaksi',
            'totalTransaksi',
            'totalPendapatan',
            'hasFilter'
        ));
    }
}