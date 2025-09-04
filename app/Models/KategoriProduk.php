<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class KategoriProduk extends Model
{
    use HasFactory;

    protected $table = 'kategori_produk';
    protected $fillable = ['nama', 'deskripsi', 'kategori_induk_id', 'is_aktif', 'slug'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($kategori) {
            $kategori->slug = Str::slug($kategori->nama);
        });

        static::updating(function ($kategori) {
            $kategori->slug = Str::slug($kategori->nama);
        });
    }

    public function parent()
    {
        return $this->belongsTo(KategoriProduk::class, 'kategori_induk_id');
    }

    public function children()
    {
        return $this->hasMany(KategoriProduk::class, 'kategori_induk_id');
    }

    public function products()
    {
        return $this->hasMany(Produk::class, 'kategori_id');
    }
}