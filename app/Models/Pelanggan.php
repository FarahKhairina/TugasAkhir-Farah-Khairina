<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';

    protected $fillable = [
        'pengguna_id',
        'tanggal_lahir',
        'jenis_kelamin',
        'telepon',
        'alamat',
        'alamat_alternatif',
        'foto_profil',
        'provinsi',
        'kota',
        'kecamatan',
        'kode_pos',
    ];

    /**
     * Relasi ke tabel pengguna
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Utama\Registrasi::class, 'pengguna_id');
    }
        public function pengguna()
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }
}