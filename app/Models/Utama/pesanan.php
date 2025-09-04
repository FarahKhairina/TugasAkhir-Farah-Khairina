<?php

namespace App\Models\Utama;

use App\Models\User;
use App\Models\Pengiriman;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pesanan extends Model
{
    use SoftDeletes;

    protected $table = 'pesanan';
    protected $dates = ['deleted_at'];
    protected $fillable = [
        'kode_pesanan',
        'pengguna_id',
        'total_harga',
        'total_diskon',
        'ongkos_kirim',
        'total_akhir',
        'status',
        'metode_pembayaran',
        'alamat_pengiriman',
        'catatan',
        'waktu_pembayaran',
        'waktu_pengiriman',
        'waktu_selesai'
    ];
    protected $casts = [
    'waktu_pengiriman' => 'datetime',
    'waktu_pembayaran' => 'datetime',
    'waktu_selesai' => 'datetime'
    ];

    public function itemPesanan()
    {
        return $this->hasMany(ItemPesanan::class, 'pesanan_id');
    }
    public function items()
    {
        return $this->hasMany(ItemPesanan::class, 'pesanan_id');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'pesanan_id');
    }
    public function pengiriman()
    {
        return $this->belongsTo(Pengiriman::class, 'pesanan_id');
    }

    public function pengguna()
    {
        return $this->belongsTo(\App\Models\User::class, 'pengguna_id');
    }
    public function detilpengguna()
    {
        return $this->belongsTo(\App\Models\Pelanggan::class, 'pengguna_id', 'pengguna_id');
    }
    
    public function produk()
    {
        return $this->belongsTo(\App\Models\Produk::class, 'produk_id');
    } 
    

}