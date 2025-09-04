<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $table = 'pengguna';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'role', // Tambahkan ini
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_terverifikasi' => 'datetime',
    ];

    // Method untuk cek apakah user adalah customer
    public function isCustomer()
    {
        return $this->role === 'pelanggan';
    }
    public function profile()
    {
        return $this->hasOne(Pelanggan::class);
    }
     public function pelanggan()
    {
        return $this->hasOne(Pelanggan::class, 'pengguna_id');
    }
    public function pesanan()
    {
        return $this->hasMany(ManajemenPesanan::class, 'pengguna_id');
    }

}
