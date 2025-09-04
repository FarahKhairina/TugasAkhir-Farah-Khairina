<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        DB::table('pengguna')->insert([
            'nama' => 'admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('kuncisakti'),
            'peran' => 'admin', // Asumsi Anda memiliki kolom role
            'email_terverifikasi' => now(),
            'telepon' => '081234567890',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}