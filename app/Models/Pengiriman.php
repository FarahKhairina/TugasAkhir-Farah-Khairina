<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengiriman extends Model
{
    protected $table = 'pengiriman';
    protected $fillable = [
        'pesanan_id',
        'metode_pengiriman',
        'nomor_resi',
        'status',
        'estimasi_pengiriman',
        'tanggal_diterima',
        'catatan',
        'updated_by'
    ];

    protected $casts = [
        'estimasi_pengiriman' => 'datetime',
        'tanggal_diterima' => 'datetime',
    ];

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pengiriman::class);
    }

    public function getLabelStatusAttribute(): string
    {
        return match($this->status) {
            'diproses' => 'Diproses',
            'dalam_pengiriman' => 'Dalam Pengiriman',
            'diterima' => 'Diterima',
            'dibatalkan' => 'Dibatalkan',
            default => $this->status,
        };
    }
}