<?php

namespace App\Models\Utama;

use App\Models\GambarProduk;
use App\Models\Produk;
use Illuminate\Database\Eloquent\Model;

class ItemPesanan extends Model
{
    protected $table = 'item_pesanan';
    protected $fillable = [
        'pesanan_id',
        'produk_id',
        'nama_produk',
        'jumlah',
        'harga_satuan',
        'diskon_satuan',
        'subtotal'
    ];

    public function pesanan()
    {
        return $this->belongsTo(\App\Models\Utama\Pesanan::class, 'pesanan_id');
    }

    public function produk()
    {
        return $this->belongsTo(\App\Models\Produk::class, 'produk_id');
    }

    public function gambar()
{
    return $this->hasOneThrough(
        GambarProduk::class,
        Produk::class,
        'id', // Foreign key on Produk table
        'produk_id', // Foreign key on GambarProduk table
        'produk_id', // Local key on ItemPesanan table
        'id' // Local key on Produk table
    )->where('is_utama', true);
}
}