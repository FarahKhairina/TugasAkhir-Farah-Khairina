<?php

namespace App\Models\Utama;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Registrasi extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $table = 'pengguna'; // Tetap menggunakan tabel 'pengguna'

    protected $fillable = [
        'nama',
        'email',
        'password',
        'peran',
        'telepon',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = bcrypt($value);
    }
    
    /**
     * Relasi ke tabel pelanggan
     */
    public function pelanggan(): HasOne
    {
        return $this->hasOne(\App\Models\Pelanggan::class, 'pengguna_id');
    }
}