<?php

namespace App\Models\Utama;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keranjang extends Model
{
    use HasFactory;

    protected $table = 'keranjang';
    protected $primaryKey = 'id';

    protected $fillable = [
        'pengguna_id',
        'produk_id',
        'nama_produk',
        'harga_produk',
        'harga_diskon',
        'gambar_produk',
        'jumlah',
        'variasi',
        'catatan',
        'expires_at'
    ];

    protected $casts = [
        'variasi' => 'array',
        'expires_at' => 'datetime'
    ];

    protected $appends = [
        'subtotal',
        'formatted_price',
        'formatted_discount_price',
        'formatted_subtotal'
    ];

    // Relasi ke produk
    public function produk()
    {
        return $this->belongsTo(\App\Models\Produk::class, 'produk_id');
    }

    // Relasi ke pengguna
    public function pengguna()
    {
        return $this->belongsTo(\App\Models\Pelanggan::class, 'pengguna_id');
    }

    // Hitung subtotal
    public function getSubtotalAttribute()
    {
        return ($this->harga_diskon ?? $this->harga_produk) * $this->jumlah;
    }

    // Cek apakah ada diskon
    public function hasDiscount()
    {
        return !is_null($this->harga_diskon);
    }

    // Format harga untuk display
    public function getFormattedPriceAttribute()
    {
        return 'Rp' . number_format($this->harga_produk, 0, ',', '.');
    }

    // Format harga diskon untuk display
    public function getFormattedDiscountPriceAttribute()
    {
        return $this->hasDiscount() ? 'Rp' . number_format($this->harga_diskon, 0, ',', '.') : null;
    }

    // Format subtotal untuk display
    public function getFormattedSubtotalAttribute()
    {
        return 'Rp' . number_format($this->subtotal, 0, ',', '.');
    }
}