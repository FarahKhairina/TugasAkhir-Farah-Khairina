<?php

namespace App\Services;

use App\Models\DiskonProduk;
use App\Models\Barang;
use App\Models\User;

class DiskonService
{
    public function getAvailableDiskon(User $user = null, Barang $barang = null)
    {
        $query = DiskonProduk::where('is_active', true)
            ->whereDate('tanggal_mulai', '<=', now())
            ->whereDate('tanggal_berakhir', '>=', now())
            ->where(function($q) use ($user, $barang) {
                // Diskon untuk semua
                $q->whereDoesntHave('pelanggan')->whereDoesntHave('barang');
                
                // Diskon untuk pelanggan tertentu
                if ($user) {
                    $q->orWhereHas('pelanggan', function($q) use ($user) {
                        $q->where('pelanggan_id', $user->id);
                    });
                }
                
                // Diskon untuk barang tertentu
                if ($barang) {
                    $q->orWhereHas('barang', function($q) use ($barang) {
                        $q->where('barang_id', $barang->id);
                    });
                }
            })
            ->where(function($q) {
                $q->whereNull('kuota')
                  ->orWhereColumn('terpakai', '<', 'kuota');
            });

        return $query->get();
    }

    public function applyDiskon($harga, DiskonProduk $diskon)
    {
        $diskonValue = $diskon->tipe === 'persentase' 
            ? $harga * ($diskon->nilai / 100)
            : $diskon->nilai;

        // Update kuota jika ada
        if ($diskon->kuota) {
            $diskon->increment('terpakai');
        }

        return [
            'harga_diskon' => max(0, $harga - $diskonValue),
            'nilai_diskon' => $diskonValue,
            'kode_diskon' => $diskon->kode_diskon
        ];
    }
}