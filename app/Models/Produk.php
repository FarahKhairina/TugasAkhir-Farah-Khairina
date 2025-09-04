<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    use SoftDeletes;

    protected $table = 'produk';

    protected $fillable = [
        'nama',
        'kode_sku',
        'slug',
        'tipe',
        'kategori_id',
        'stok',
        'terjual', // Tambahkan ini
        'harga_beli',
        'harga_jual',
        'persentase_diskon',
        'tanggal_mulai_diskon',
        'tanggal_berakhir_diskon',
        'berat',
        'dimensi',
        'deskripsi',
        'is_unggulan',
        'is_aktif',
    ];

    protected $casts = [
        'tipe' => 'string',
        'stok' => 'integer',
        'terjual' => 'integer', // Tambahkan ini
        'harga_beli' => 'decimal:2',
        'harga_jual' => 'decimal:2',
        'persentase_diskon' => 'decimal:2',
        'berat' => 'decimal:2',
        'is_unggulan' => 'boolean',
        'is_aktif' => 'boolean',
        'tanggal_mulai_diskon' => 'datetime',
        'tanggal_berakhir_diskon' => 'datetime',
    ];

    /**
     * Get the kategori that owns the produk.
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriProduk::class, 'kategori_id');
    }

    /**
     * Get the product images.
     */
    public function gambarProduk(): HasMany
    {
        return $this->hasMany(gambarProduk::class);
    }

    /**
     * Scope a query to only include active products.
     */
    public function scopeActive($query)
    {
        return $query->where('is_aktif', true);
    }

    /**
     * Scope a query to only include featured products.
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_unggulan', true);
    }

    /**
     * Scope a query to only include physical products.
     */
    public function scopePhysical($query)
    {
        return $query->where('tipe', 'fisik');
    }

    /**
     * Scope a query to only include digital products.
     */
    public function scopeDigital($query)
    {
        return $query->where('tipe', 'digital');
    }
    public function diskon()
    {
        return $this->hasOne(Diskon::class);
    }

    //tambahan untuk halaman web produk

    // Di model Produk
public function hasActiveDiscount()
{
    return $this->persentase_diskon > 0 &&
           $this->tanggal_mulai_diskon <= now() &&
           $this->tanggal_berakhir_diskon >= now();
}

public function getHargaJualAfterDiscountAttribute()
{
    return $this->harga_jual * (1 - ($this->persentase_diskon / 100));
}

// Relasi

public function gambar()
{
   // return $this->hasMany(GambarProduk::class);
    return $this->hasMany(GambarProduk::class, 'produk_id');
}

// tambahan untukproduk di halaman web


}