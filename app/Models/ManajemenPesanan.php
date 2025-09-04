<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Utama\itemPesanan;
use App\Models\Utama\Pembayaran;
use Illuminate\Database\Eloquent\SoftDeletes;

class ManajemenPesanan extends Model
{
    use SoftDeletes;

    protected $table = 'pesanan';

    protected $fillable = [
        'kode_pesanan',
        'pengguna_id',
        'total_harga',
        'total_diskon',
        'ongkos_kirim',
        'total_akhir',
        'status',
        'metode_pembayaran',
        'alamat_pengiriman',
        'catatan',
        'waktu_pembayaran',
        'waktu_pengiriman',
        'waktu_selesai'
    ];

    protected $dates = [
        'waktu_pembayaran',
        'waktu_pengiriman',
        'waktu_selesai',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    /**
     * Relasi ke item pesanan
     */
    public function itemPesanan()
    {
        return $this->hasMany(ItemPesanan::class, 'pesanan_id');
    }

    /**
     * Relasi ke pembayaran
     */
    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'pesanan_id');
    }

    /**
     * Relasi ke pengguna
     */
    public function pengguna()
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }

    /**
     * Relasi ke pelanggan melalui pengguna
     */
    public function pelanggan()
    {
        return $this->hasOneThrough(
            Pelanggan::class,
            User::class,
            'id', // Foreign key pada tabel user
            'pengguna_id', // Foreign key pada tabel pelanggan
            'pengguna_id', // Local key pada tabel pesanan
            'id' // Local key pada tabel user
        );
    }
}
