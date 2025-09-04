<?php
// app/Models/Diskon.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Diskon extends Model
{
    use HasFactory;

    protected $table = 'diskon';
    protected $fillable = [
        'produk_id',
        'persentase_diskon',
        'tanggal_mulai_diskon',
        'tanggal_berakhir_diskon'
    ];

    protected $dates = [
        'tanggal_mulai_diskon',
        'tanggal_berakhir_diskon',
        'created_at',
        'updated_at'
    ];

    // Relasi ke produk
    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    // Scope untuk diskon aktif
    public function scopeActive($query)
    {
        return $query->where('tanggal_mulai_diskon', '<=', now())
                     ->where('tanggal_berakhir_diskon', '>=', now());
    }

    // Scope untuk diskon akan datang
    public function scopeUpcoming($query)
    {
        return $query->where('tanggal_mulai_diskon', '>', now());
    }

    // Scope untuk diskon kadaluarsa
    public function scopeExpired($query)
    {
        return $query->where('tanggal_berakhir_diskon', '<', now());
    }
}