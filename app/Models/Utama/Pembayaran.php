<?php

namespace App\Models\Utama;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $fillable = [
        'pesanan_id',
        'kode_pembayaran',
        'metode',
        'jumlah',
        'status',
        'kode_transaksi',
        'data_response',
        'bukti_pembayaran'
    ];

    protected $casts = [
        'data_response' => 'array',
    ];

    public function pesanan()
    {
        return $this->belongsTo(\App\Models\utama\Pesanan::class, 'pesanan_id');
    }
}