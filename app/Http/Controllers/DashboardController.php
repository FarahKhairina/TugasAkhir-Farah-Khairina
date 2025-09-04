<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\User;
use App\Models\Utama\Pesanan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung statistik utama
        $totalProduk = Produk::count();
        $totalPelanggan = User::where('role', 'pelanggan')->count();
        $pesananBaru = Pesanan::where('status', 'menunggu_pembayaran')->count();

        // Ambil 5 pesanan terbaru
        $pesananTerbaru = Pesanan::with('pengguna')
            ->latest()
            ->take(5)
            ->get();

        // Data untuk grafik penjualan 7 hari terakhir
        $grafikPenjualan = $this->generateSalesChartData();

        // Data untuk grafik status pesanan
        $statusPesanan = $this->generateOrderStatusData();

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalPelanggan',
            'pesananBaru',
            'pesananTerbaru',
            'grafikPenjualan',
            'statusPesanan'
        ));
    }

    private function generateSalesChartData()
    {
        $labels = [];
        $data = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $labels[] = $date->format('D, d M');

            $total = Pesanan::whereDate('created_at', $date)
                ->where('status', '!=', 'dibatalkan')
                ->sum('total_akhir');

            $data[] = $total;
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

    private function generateOrderStatusData()
    {
        $statuses = [
            'menunggu_pembayaran',
            'diproses',
            'dikirim',
            'selesai',
            'dibatalkan'
        ];

        $labels = [];
        $data = [];

        foreach ($statuses as $status) {
            $count = Pesanan::where('status', $status)->count();
            if ($count > 0) {
                $labels[] = ucfirst(str_replace('_', ' ', $status));
                $data[] = $count;
            }
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }
}
