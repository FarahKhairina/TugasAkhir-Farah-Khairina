<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GambarProduk extends Model
{
    protected $table = 'gambar_produk';
    
    protected $fillable = [
        'produk_id',
        'url_gambar',
        'alt_text',
        'urutan',
        'is_utama'
    ];

    protected $casts = [
        'is_utama' => 'boolean'
    ];

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class);
        return $this->belongsTo(Produk::class, 'produk_id');
    }
}