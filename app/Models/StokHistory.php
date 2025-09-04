<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokHistory extends Model
{
    protected $table = 'stok_history';
    protected $fillable = [
        'produk_id',
        'pengguna_id',
        'jenis_penyesuaian',
        'jumlah',
        'stok_sebelum',
        'stok_sesudah',
        'alasan'
    ];
    
    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}