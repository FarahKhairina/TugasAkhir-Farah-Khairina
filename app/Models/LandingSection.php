<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LandingSection extends Model
{
    use HasFactory;

    protected $table = 'landing_sections';
    protected $fillable = [
        'section_name',
        'judul',
        'konten',
        'gambar',
        'teks_tombol',
        'link_tombol',
        'urutan',
        'aktif'
    ];

    // Scope untuk section aktif
    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }

    // Scope untuk mencari berdasarkan nama section
    public function scopeNamaSection($query, $nama)
    {
        return $query->where('section_name', $nama);
    }
}
