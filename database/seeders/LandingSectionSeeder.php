<?php
// database/seeders/LandingSectionSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LandingSection;

class LandingSectionSeeder extends Seeder
{
    public function run()
    {
        $sections = [
            // Hero Section
            [
                'section_name' => 'hero',
                'judul' => 'Furnitur Elegan untuk Hunian Modern',
                'konten' => 'Temukan furnitur buatan tangan yang menggabungkan desain timeless dengan kenyamanan luar biasa.',
                'gambar' => 'https://st4.depositphotos.com/2756452/24314/i/450/depositphotos_243149152-stock-photo-bottle-perfume-water-splash-beach.jpg',
                'teks_tombol' => 'Belanja Sekarang',
                'link_tombol' => '/produk',
                'urutan' => 1,
                'aktif' => true,
            ],

            // Fitur 1
            [
                'section_name' => 'fitur',
                'judul' => 'Kualitas Handmade',
                'konten' => 'Setiap produk dibuat dengan teliti oleh pengrajin ahli menggunakan teknik tradisional.',
                'gambar' => null,
                'teks_tombol' => null,
                'link_tombol' => null,
                'urutan' => 2,
                'aktif' => true,
            ],

            // Fitur 2
            [
                'section_name' => 'fitur',
                'judul' => 'Material Berkualitas',
                'konten' => 'Kami menggunakan bahan ramah lingkungan dan berkualitas tinggi untuk produk kami.',
                'gambar' => null,
                'teks_tombol' => null,
                'link_tombol' => null,
                'urutan' => 3,
                'aktif' => true,
            ],

            // Fitur 3
            [
                'section_name' => 'fitur',
                'judul' => 'Pengiriman Cepat',
                'konten' => 'Gratis ongkir untuk semua pesanan di atas Rp 3.000.000 ke seluruh Indonesia.',
                'gambar' => null,
                'teks_tombol' => null,
                'link_tombol' => null,
                'urutan' => 4,
                'aktif' => true,
            ],

            // Section Produk Unggulan
            [
                'section_name' => 'produk_unggulan',
                'judul' => 'Koleksi Terbaik Kami',
                'konten' => 'Temukan pilihan furnitur eksklusif untuk melengkapi setiap ruangan di rumah Anda.',
                'gambar' => null,
                'teks_tombol' => 'Lihat Semua Produk',
                'link_tombol' => '/produk',
                'urutan' => 5,
                'aktif' => true,
            ],

            // Section Testimoni
            [
                'section_name' => 'testimoni',
                'judul' => 'Apa Kata Pelanggan Kami',
                'konten' => 'Jangan hanya percaya kata kami - lihat apa kata pelanggan yang sudah membeli produk kami.',
                'gambar' => null,
                'teks_tombol' => null,
                'link_tombol' => null,
                'urutan' => 6,
                'aktif' => true,
            ],

            // Newsletter
            [
                'section_name' => 'newsletter',
                'judul' => 'Berlangganan Newsletter',
                'konten' => 'Dapatkan penawaran eksklusif, produk baru, dan inspirasi desain langsung ke email Anda.',
                'gambar' => null,
                'teks_tombol' => 'Berlangganan Sekarang',
                'link_tombol' => '#newsletter',
                'urutan' => 7,
                'aktif' => true,
            ],
        ];

        foreach ($sections as $section) {
            LandingSection::create($section);
        }
    }
}
