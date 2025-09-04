<?php

// app/Models/Testimoni.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimoni extends Model
{
    use HasFactory;
    protected $table='testimoni';
    protected $fillable = [
        'nama',
        'jabatan',
        'isi',
        'rating',
        'foto',
        'aktif',
        'produk_id' // opsional jika testimoni terkait produk tertentu
    ];

    // Scope aktif
    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }

    // Relasi ke produk (jika ada)
    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    // Bintang rating
    public function bintangRating()
    {
        return str_repeat('★', $this->rating) . str_repeat('☆', 5 - $this->rating);
    }
}
