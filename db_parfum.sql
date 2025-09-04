-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 17 Agu 2025 pada 17.11
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_parfum`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `gambar_produk`
--

CREATE TABLE `gambar_produk` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `produk_id` bigint(20) UNSIGNED NOT NULL,
  `url_gambar` varchar(255) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `urutan` int(11) NOT NULL DEFAULT 1,
  `is_utama` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `gambar_produk`
--

INSERT INTO `gambar_produk` (`id`, `produk_id`, `url_gambar`, `alt_text`, `urutan`, `is_utama`, `created_at`, `updated_at`) VALUES
(18, 5, 'produk_images/5/2kPnjxZgn1LMT1lOLNP8hCk25HsVnjLRPMUJnq57.png', 'Nagita Slavina', 1, 1, '2025-07-10 02:08:52', '2025-07-10 02:08:52'),
(19, 6, 'produk_images/6/px1gKMWUslHPLZl9wlxDyydOSFHRF83rjx6oFCYe.png', 'Taylor Swift', 1, 1, '2025-07-10 02:14:46', '2025-07-10 02:14:46'),
(20, 7, 'produk_images/7/HFvHokafnr4sTFDWFB3ge39ITneUwfzCeeNhK95Z.png', 'Sweet Vanilla Sugar', 1, 1, '2025-07-10 02:20:16', '2025-07-10 02:20:16'),
(21, 8, 'produk_images/8/3e8OAaVhA4n9qLpjOZDgDED1MDt7qd2zIrWMfxvg.png', 'Savage Night', 1, 1, '2025-07-10 02:22:49', '2025-07-10 02:22:49'),
(23, 10, 'produk_images/10/50Echx3f1n4Sgzj7hhYqKLDrTswRu6ynJyZn2ArB.png', 'Vanilla Musk', 1, 1, '2025-07-10 02:27:58', '2025-07-10 02:27:58'),
(24, 11, 'produk_images/11/xJ8zN9YYCmIQFweSug6nOHB5TgnFNUVmCFYNwd5I.png', 'Cashmere Essence', 1, 1, '2025-07-10 02:30:28', '2025-07-10 02:30:28'),
(27, 11, 'produk_images/11/X5Qs866GbyHI2e3mN846y0dqJET8hR2ArGDLrlqM.jpg', 'Cashmere Essence', 1, 0, '2025-08-07 06:44:02', '2025-08-07 06:44:02'),
(32, 10, 'produk_images/10/rYY5MUlbPUD2BiZ1ctk3SXcu1Md8ASsDmnmsffaX.jpg', 'Vanilla Musk', 1, 0, '2025-08-09 02:46:01', '2025-08-09 02:46:01'),
(33, 8, 'produk_images/8/8i04AdNxTPWDfgoCKt9C1rL4gpKRPO6KoK7mLKtt.jpg', 'Savage Night', 1, 0, '2025-08-09 02:47:32', '2025-08-09 02:47:32'),
(34, 13, 'produk_images/13/y5CrL26ic8P4NFTfSl0Gor2JbCuEyBctdiPrvxWG.jpg', 'Avril Lavigne Forbbiden Rose', 1, 1, '2025-08-12 12:57:03', '2025-08-12 12:57:03'),
(35, 13, 'produk_images/13/TsSfOBIOYxM5yr8elM6e46j5WKEhJ46CzADIO64c.jpg', 'Avril Lavigne Forbbiden Rose', 1, 0, '2025-08-12 12:57:03', '2025-08-12 12:57:03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `item_pesanan`
--

CREATE TABLE `item_pesanan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pesanan_id` bigint(20) UNSIGNED NOT NULL,
  `produk_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_satuan` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `item_pesanan`
--

INSERT INTO `item_pesanan` (`id`, `pesanan_id`, `produk_id`, `nama_produk`, `jumlah`, `harga_satuan`, `subtotal`, `created_at`, `updated_at`) VALUES
(39, 34, 10, 'Vanilla Musk', 1, 55000.00, 55000.00, '2025-08-11 06:40:36', '2025-08-11 06:40:36'),
(40, 35, 13, 'Avril Lavigne Forbbiden Rose', 1, 50000.00, 50000.00, '2025-08-13 03:38:59', '2025-08-13 03:38:59'),
(41, 36, 13, 'Avril Lavigne Forbbiden Rose', 2, 50000.00, 100000.00, '2025-08-13 14:59:09', '2025-08-13 14:59:09'),
(42, 37, 13, 'Avril Lavigne Forbbiden Rose', 2, 50000.00, 100000.00, '2025-08-14 13:16:05', '2025-08-14 13:16:05'),
(43, 38, 13, 'Avril Lavigne Forbbiden Rose', 1, 50000.00, 50000.00, '2025-08-15 00:23:29', '2025-08-15 00:23:29'),
(44, 39, 6, 'Taylor Swift', 1, 55000.00, 55000.00, '2025-08-15 06:37:19', '2025-08-15 06:37:19'),
(45, 40, 10, 'Vanilla Musk', 9, 55000.00, 495000.00, '2025-08-15 06:39:41', '2025-08-15 06:39:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_produk`
--

CREATE TABLE `kategori_produk` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `kategori_induk_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_aktif` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kategori_produk`
--

INSERT INTO `kategori_produk` (`id`, `nama`, `slug`, `deskripsi`, `kategori_induk_id`, `is_aktif`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Parfum Unisex', 'parfum-unisex', 'Segala jenis Parfum yang bisa digunakan Oleh pria dan wanita', NULL, 1, '2025-07-04 10:58:49', '2025-07-10 01:23:08', '2025-07-04 11:04:32'),
(2, 'Parfum Pria', 'parfum-pria', 'Segala Jenis Parfum Pria', NULL, 1, '2025-07-04 11:06:59', '2025-07-10 01:22:07', '2025-07-05 03:41:25'),
(5, 'Parfum Wanita', 'parfum-wanita', 'Segala Jenis parfum Wanita', NULL, 1, '2025-07-05 07:04:50', '2025-07-10 01:22:35', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `keranjang`
--

CREATE TABLE `keranjang` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pengguna_id` bigint(20) UNSIGNED NOT NULL,
  `produk_id` bigint(20) UNSIGNED NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `harga_produk` decimal(12,2) NOT NULL,
  `harga_diskon` decimal(12,2) DEFAULT NULL,
  `gambar_produk` varchar(255) DEFAULT NULL,
  `jumlah` int(11) NOT NULL DEFAULT 1,
  `subtotal` decimal(12,2) GENERATED ALWAYS AS (case when `harga_diskon` is not null then `harga_diskon` else `harga_produk` end * `jumlah`) STORED,
  `variasi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Pilihan variasi produk seperti warna, ukuran' CHECK (json_valid(`variasi`)),
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL COMMENT 'Waktu kadaluarsa item keranjang'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `keranjang`
--

INSERT INTO `keranjang` (`id`, `pengguna_id`, `produk_id`, `nama_produk`, `harga_produk`, `harga_diskon`, `gambar_produk`, `jumlah`, `variasi`, `catatan`, `created_at`, `updated_at`, `expires_at`) VALUES
(5, 4, 1, 'Kursi Jadi', 1500000.00, 1485000.00, 'produk_images/1/9ygAcgX0la02uuSYjkuCzOTR4tI2qnlOw3pNVKLo.png', 1, NULL, NULL, '2025-07-06 12:40:56', '2025-07-06 12:40:56', '2025-07-09 12:40:56'),
(68, 10, 8, 'Savage Night', 60000.00, NULL, 'produk_images/8/3e8OAaVhA4n9qLpjOZDgDED1MDt7qd2zIrWMfxvg.png', 1, NULL, NULL, '2025-08-11 07:01:54', '2025-08-11 07:01:54', '2025-08-14 07:01:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `landing_sections`
--

CREATE TABLE `landing_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `section_name` varchar(255) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `konten` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `teks_tombol` varchar(255) DEFAULT NULL,
  `link_tombol` varchar(255) DEFAULT NULL,
  `urutan` int(11) NOT NULL DEFAULT 0,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `landing_sections`
--

INSERT INTO `landing_sections` (`id`, `section_name`, `judul`, `konten`, `gambar`, `teks_tombol`, `link_tombol`, `urutan`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'hero', 'Furnitur Elegan untuk Hunian Modern', 'Temukan furnitur buatan tangan yang menggabungkan desain timeless dengan kenyamanan luar biasa.', 'https://images.unsplash.com/photo-1556909212-d5b604d0c90d?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80', 'Belanja Sekarang', '/produk', 1, 1, '2025-07-19 08:38:15', '2025-07-19 08:38:15'),
(2, 'fitur', 'Kualitas Handmade', 'Setiap produk dibuat dengan teliti oleh pengrajin ahli menggunakan teknik tradisional.', NULL, NULL, NULL, 2, 1, '2025-07-19 08:38:15', '2025-07-19 08:38:15'),
(3, 'fitur', 'Material Berkualitas', 'Kami menggunakan bahan ramah lingkungan dan berkualitas tinggi untuk produk kami.', NULL, NULL, NULL, 3, 1, '2025-07-19 08:38:15', '2025-07-19 08:38:15'),
(4, 'fitur', 'Pengiriman Cepat', 'Gratis ongkir untuk semua pesanan di atas Rp 3.000.000 ke seluruh Indonesia.', NULL, NULL, NULL, 4, 1, '2025-07-19 08:38:15', '2025-07-19 08:38:15'),
(5, 'produk_unggulan', 'Koleksi Terbaik Kami', 'Temukan pilihan furnitur eksklusif untuk melengkapi setiap ruangan di rumah Anda.', NULL, 'Lihat Semua Produk', '/produk', 5, 1, '2025-07-19 08:38:15', '2025-07-19 08:38:15'),
(6, 'testimoni', 'Apa Kata Pelanggan Kami', 'Jangan hanya percaya kata kami - lihat apa kata pelanggan yang sudah membeli produk kami.', NULL, NULL, NULL, 6, 1, '2025-07-19 08:38:15', '2025-07-19 08:38:15'),
(7, 'newsletter', 'Berlangganan Newsletter', 'Dapatkan penawaran eksklusif, produk baru, dan inspirasi desain langsung ke email Anda.', NULL, 'Berlangganan Sekarang', '#newsletter', 7, 1, '2025-07-19 08:38:16', '2025-07-19 08:38:16');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000001_create_cache_table', 1),
(2, '0001_01_01_000002_create_jobs_table', 1),
(3, '2025_06_29_160043_create_sessions_table', 1),
(4, '2025_07_04_141738_create_user_and_customer_tables', 2),
(5, '2025_07_04_142110_create_product_related_tables', 3),
(6, '2025_07_04_142225_create_order_related_tables', 4),
(7, '2025_07_04_143343_create_discount_wishlist_review_tables', 5),
(8, '2025_07_05_202358_create_diskons_table', 6),
(9, '2025_08_15_000000_create_password_reset_tokens_table', 7),
(10, '2025_08_17_213256_add_reset_code_to_password_reset_tokens_table', 8);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `reset_code` varchar(6) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `reset_code`, `created_at`) VALUES
('Irfansabrian9@gmail.com', 'vyfnvpAAmCP6kdwwlx82WO7kCPxLbp1ijbt9KCGuhR75nTZpGFPZMMjanYpCuyEn', '481121', '2025-08-17 15:01:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pengguna_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('pria','wanita','lainnya') DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `alamat_alternatif` text DEFAULT NULL,
  `foto_profil` varchar(255) DEFAULT NULL,
  `provinsi` varchar(255) DEFAULT NULL,
  `kota` varchar(255) DEFAULT NULL,
  `kecamatan` varchar(255) DEFAULT NULL,
  `kode_pos` varchar(10) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pelanggan`
--

INSERT INTO `pelanggan` (`id`, `pengguna_id`, `tanggal_lahir`, `jenis_kelamin`, `telepon`, `alamat`, `alamat_alternatif`, `foto_profil`, `provinsi`, `kota`, `kecamatan`, `kode_pos`, `created_at`, `updated_at`) VALUES
(2, 4, '2010-10-10', 'wanita', '08992349999', 'Jl.PGA', NULL, 'profile-photos/8f4OEd4dLXhj0jFK7zoXf1AfWkyTqYJ8RdH4qjAK.png', 'Kalimantan Barat', 'Pontianak', 'Pontianak Selatan', '78121', '2025-07-06 08:09:28', '2025-07-06 08:09:28'),
(4, 6, '2009-11-25', 'wanita', '081234567890', 'jl wansagaf no 7', NULL, 'profile-photos/fheXEDAfGOL2Nhzz60Uz3u5yPctpNqmaMt6UeKoS.png', 'kalimantan barat', 'pontianak', NULL, '78116', '2025-07-31 04:22:47', '2025-08-05 22:50:48'),
(7, 9, NULL, NULL, '08123456789', 'Jl. karimata No.10', NULL, NULL, 'Kalimantan Barat', 'Pontianak', NULL, '78116', '2025-08-10 06:44:43', '2025-08-10 06:44:43'),
(8, 10, NULL, NULL, '0812345678910', 'Jl. 123', NULL, NULL, 'Kalimantan Barat', 'Pontianak', NULL, '78116', '2025-08-11 06:40:36', '2025-08-11 06:40:36'),
(9, 11, NULL, NULL, '08123456789', 'Jl.Wan sagaf', NULL, NULL, 'Kalimantan Barat', 'Pontianak', NULL, '78116', '2025-08-15 00:23:29', '2025-08-15 00:23:29'),
(10, 12, NULL, NULL, '08123456789', 'Jl. Ayani', NULL, NULL, 'Kalimantan Barat', 'Pontianak', NULL, '78116', '2025-08-15 06:37:19', '2025-08-15 06:37:19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pesanan_id` bigint(20) UNSIGNED NOT NULL,
  `kode_pembayaran` varchar(50) NOT NULL,
  `metode` varchar(50) NOT NULL,
  `jumlah` decimal(12,2) NOT NULL,
  `status` enum('pending','berhasil','gagal','dikembalikan') NOT NULL DEFAULT 'pending',
  `kode_transaksi` varchar(100) DEFAULT NULL,
  `data_response` text DEFAULT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pembayaran`
--

INSERT INTO `pembayaran` (`id`, `pesanan_id`, `kode_pembayaran`, `metode`, `jumlah`, `status`, `kode_transaksi`, `data_response`, `bukti_pembayaran`, `created_at`, `updated_at`, `deleted_at`) VALUES
(21, 34, 'PAY-MIU8UWDWQT', 'e_wallet', 77000.00, 'pending', NULL, '{\"nama_pengirim\":\"coba1\",\"e_wallet\":\"DANA\",\"nomor_hp\":\"0812345678910\"}', 'bukti_pembayaran/payment_1754894850_4SC3RhQLDr.png', '2025-08-11 06:47:30', '2025-08-11 06:47:30', NULL),
(22, 35, 'PAY-8SUBLN6YM1', 'e_wallet', 60000.00, 'pending', NULL, '{\"nama_pengirim\":\"Fidella\",\"e_wallet\":\"DANA\",\"nomor_hp\":\"081234567890\"}', 'bukti_pembayaran/payment_1755056386_nZJ9M0dUfx.png', '2025-08-13 03:39:46', '2025-08-13 03:39:46', NULL),
(23, 36, 'PAY-NQOUU9WPIM', 'e_wallet', 110000.00, 'pending', NULL, '{\"nama_pengirim\":\"Lala\",\"e_wallet\":\"DANA\",\"nomor_hp\":\"081234567890\"}', 'bukti_pembayaran/payment_1755097207_N83qcKbsUL.png', '2025-08-13 15:00:07', '2025-08-13 15:00:07', NULL),
(24, 37, 'PAY-T4HKUW3EWY', 'transfer_bank', 110000.00, 'pending', NULL, NULL, 'bukti_pembayaran/payment_1755177449_0iLITNOpar.png', '2025-08-14 13:17:29', '2025-08-14 13:17:29', NULL),
(25, 38, 'PAY-9PWLWLCLCX', 'transfer_bank', 72000.00, 'pending', NULL, NULL, 'bukti_pembayaran/payment_1755217432_QIjfVyKmiQ.png', '2025-08-15 00:23:52', '2025-08-15 00:23:52', NULL),
(26, 40, 'PAY-AQONTMBGM7', 'transfer_bank', 505000.00, 'pending', NULL, NULL, 'bukti_pembayaran/payment_1755239995_VWVbA1jmzl.png', '2025-08-15 06:39:56', '2025-08-15 06:39:56', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengguna`
--

CREATE TABLE `pengguna` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `email_terverifikasi` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','penjual','pelanggan') NOT NULL DEFAULT 'pelanggan',
  `telepon` varchar(20) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pengguna`
--

INSERT INTO `pengguna` (`id`, `nama`, `email`, `email_terverifikasi`, `password`, `role`, `telepon`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'admin', 'admin@admin.com', '2025-07-04 07:20:19', '$2y$12$harT2BnLBlgX.oa3UV6fBu1SClyklUvWguOffu1LNsxGOyE0iJ5Ie', 'admin', '081234567890', NULL, '2025-07-04 07:20:19', '2025-07-04 07:20:19', NULL),
(3, 'Naia', 'naia@gmail.com', NULL, '$2y$12$3nweuExess5Y7LOAVxMpQ.G1K5MppCvvmfXI2wul.8byeisgS8ICG', 'pelanggan', NULL, NULL, '2025-07-06 05:50:19', '2025-07-06 05:50:19', NULL),
(4, 'Naia Fathia', 'fathia@gmail.com', NULL, '$2y$12$m2.SBzJLg6l4.XO2h9sEQe52hW22lcIm/csspZqhsEXsrI4bKR2fK', 'pelanggan', NULL, NULL, '2025-07-06 08:04:44', '2025-07-06 08:04:44', NULL),
(6, 'FidellaCetta', 'cetta@gmail.com', NULL, '$2y$12$7ab4F3K7cVqwI4wuxyy5neLfQmEEsi5hMkoCo3NiN3FjRoXqFXgbC', 'pelanggan', NULL, NULL, '2025-07-31 04:19:02', '2025-07-31 04:19:02', NULL),
(8, 'ferry', 'ferry@gmail.com', NULL, '$2y$12$2Wk6wO/ISPVIe6JmYwzouOKsiCm9k3tAYYw4kQ7z2cRiRXD57Zpo.', 'pelanggan', NULL, NULL, '2025-08-06 01:16:04', '2025-08-06 01:16:04', NULL),
(9, 'cobaaja', 'coba@gmail.com', NULL, '$2y$12$vsXN4NRDSCBsXHY4n2CVbOb7EU7Z8qdtihIDON4bZ/MJEqvbCrE0.', 'pelanggan', NULL, NULL, '2025-08-10 06:42:27', '2025-08-10 06:42:27', NULL),
(10, 'coba1', 'coba1@gmail.com', NULL, '$2y$12$2TgOtDpIoflaIztz4CCaSOVqgHPruwDK7Yh5qWLJTJV1BHxlfCNxq', 'pelanggan', NULL, NULL, '2025-08-11 06:38:03', '2025-08-11 06:38:03', NULL),
(11, 'farah', 'farah@gmail.com', NULL, '$2y$12$ORMfPnTpwqNFo8MCefJky.oLRFOiDh2KQtI5nyZev2bcrK2AFCkRC', 'pelanggan', NULL, NULL, '2025-08-14 13:21:08', '2025-08-14 13:21:08', NULL),
(12, 'udin', 'udin@gmail.com', NULL, '$2y$12$X3kerb0XKOVAFLl7taNjxeQ.U8/BrEUNIj0SFopqDzHpbB7K9PGB6', 'pelanggan', NULL, NULL, '2025-08-15 06:34:37', '2025-08-15 06:34:37', NULL),
(13, 'Irfan Sabrian', 'irfan@gmail.com', NULL, '$2y$12$DPB2oM5sVvhnkw6lC7nWAucM.X.r/boW82xaKQNsSmbZMktFo.A8y', 'pelanggan', NULL, NULL, '2025-08-17 12:34:47', '2025-08-17 12:34:47', NULL),
(14, 'Irfan Sabrian Fadhillah', 'irfansabrian9@gmail.com', NULL, '$2y$12$Zkf8pHA8HF4lYH9jV.EI/.08HVFk1sbhbu1rDC3By/tbjns8fTbbq', 'pelanggan', NULL, NULL, '2025-08-17 13:02:44', '2025-08-17 14:52:22', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesanan`
--

CREATE TABLE `pesanan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_pesanan` varchar(50) NOT NULL,
  `pengguna_id` bigint(20) UNSIGNED NOT NULL,
  `total_harga` decimal(12,2) NOT NULL,
  `ongkos_kirim` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_akhir` decimal(12,2) NOT NULL,
  `status` enum('menunggu_pembayaran','diproses','dikirim','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu_pembayaran',
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `alamat_pengiriman` text NOT NULL,
  `catatan` text DEFAULT NULL,
  `waktu_pembayaran` timestamp NULL DEFAULT NULL,
  `waktu_pengiriman` timestamp NULL DEFAULT NULL,
  `waktu_selesai` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `ekspedisi` text NOT NULL,
  `layanan_pengiriman` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pesanan`
--

INSERT INTO `pesanan` (`id`, `kode_pesanan`, `pengguna_id`, `total_harga`, `ongkos_kirim`, `total_akhir`, `status`, `metode_pembayaran`, `alamat_pengiriman`, `catatan`, `waktu_pembayaran`, `waktu_pengiriman`, `waktu_selesai`, `created_at`, `updated_at`, `deleted_at`, `ekspedisi`, `layanan_pengiriman`) VALUES
(34, 'ORD-KYIL3N0Z', 10, 55000.00, 22000.00, 77000.00, 'selesai', 'e_wallet', 'Jl. 123, Pontianak, Kalimantan Barat, 78116', 'Alkoholnya 12%', '2025-08-11 06:47:30', NULL, '2025-08-14 13:35:50', '2025-08-11 06:40:36', '2025-08-14 13:35:50', NULL, 'jnt', 'Express'),
(35, 'ORD-U8MVKDK1', 6, 50000.00, 10000.00, 60000.00, 'selesai', 'e_wallet', 'jl wansagaf no 7, pontianak, kalimantan barat, 78116', 'Alkoholnya sedikit', '2025-08-13 03:39:46', '2025-08-13 03:42:12', '2025-08-13 03:45:23', '2025-08-13 03:38:59', '2025-08-13 03:45:23', NULL, 'jne', 'REG'),
(36, 'ORD-P3SVCKFX', 6, 100000.00, 10000.00, 110000.00, 'selesai', 'e_wallet', 'jl wansagaf no 7, pontianak, kalimantan barat, 78116', NULL, '2025-08-13 15:00:07', NULL, '2025-08-14 13:19:38', '2025-08-13 14:59:09', '2025-08-14 13:19:38', NULL, 'jne', 'REG'),
(37, 'ORD-FXXSC95D', 6, 100000.00, 10000.00, 110000.00, 'selesai', 'transfer_bank', 'jl wansagaf no 7, pontianak, kalimantan barat, 78116', NULL, '2025-08-14 13:17:29', '2025-08-14 13:18:50', '2025-08-14 13:19:18', '2025-08-14 13:16:05', '2025-08-14 13:19:18', NULL, 'jne', 'REG'),
(38, 'ORD-MRJRCUVW', 11, 50000.00, 22000.00, 72000.00, 'diproses', 'transfer_bank', 'Jl.Wan sagaf, Pontianak, Kalimantan Barat, 78116', '-', '2025-08-15 00:23:52', NULL, NULL, '2025-08-15 00:23:29', '2025-08-15 00:23:52', NULL, 'jnt', 'Express'),
(39, 'ORD-WOG2QIWI', 12, 55000.00, 10000.00, 65000.00, 'menunggu_pembayaran', 'transfer_bank', 'Jl. Ayani, Pontianak, Kalimantan Barat, 78116', NULL, NULL, NULL, NULL, '2025-08-15 06:37:19', '2025-08-15 06:37:19', NULL, 'jne', 'REG'),
(40, 'ORD-MGIBCELR', 12, 495000.00, 10000.00, 505000.00, 'dikirim', 'transfer_bank', 'Jl. Ayani, Pontianak, Kalimantan Barat, 78116', NULL, '2025-08-15 06:39:56', '2025-08-15 06:41:09', NULL, '2025-08-15 06:39:41', '2025-08-15 06:41:09', NULL, 'jne', 'REG');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `kode_sku` varchar(50) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `tipe` enum('fisik','digital') NOT NULL DEFAULT 'fisik',
  `kategori_id` bigint(20) UNSIGNED NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `terjual` int(11) NOT NULL DEFAULT 0,
  `harga_beli` decimal(12,2) NOT NULL,
  `harga_jual` decimal(12,2) NOT NULL,
  `berat` decimal(10,2) DEFAULT NULL COMMENT 'dalam gram',
  `deskripsi` text DEFAULT NULL,
  `is_unggulan` tinyint(1) NOT NULL DEFAULT 0,
  `is_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id`, `nama`, `kode_sku`, `slug`, `tipe`, `kategori_id`, `stok`, `terjual`, `harga_beli`, `harga_jual`, `berat`, `deskripsi`, `is_unggulan`, `is_aktif`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Kursi Jadi', 'edfddb', 'kursi-jadi', 'fisik', 1, 10, 0, 1000000.00, 1500000.00, 1500.00, 'FDFSDSDD\r\nDFDSFS\r\nFSDFS\r\nDFSDF\r\nSDF\r\nF', 0, 1, '2025-07-05 10:41:22', '2025-07-10 01:41:59', '2025-07-10 01:41:59'),
(2, 'Lemari Kaca', '1339', 'lemari-kaca', 'fisik', 1, 2, 0, 800000.00, 1200000.00, 1500.00, 'fagnnkn', 0, 1, '2025-07-05 10:42:22', '2025-07-05 10:43:21', '2025-07-05 10:43:21'),
(3, 'Meja Komputer', '132345', 'meja-komputer', 'fisik', 1, 15, 0, 1000000.00, 1500000.00, 1300.00, 'ffafafafa\r\nafafa\r\naff\r\nafas\r\nf\r\nffa', 0, 1, '2025-07-05 10:44:12', '2025-07-10 01:41:55', '2025-07-10 01:41:55'),
(4, 'AB BLUE SEDUCTION', 'ABS', 'ab-blue-seduction', 'fisik', 2, 25, 0, 40000.00, 42000.00, 100.00, 'MAESTRO PARFUM OFFICIAL STORE\r\nProduk parfum Import Eropa berkualitas yang aromanya terinspirasi dari brand Parfum terkenal. Dibuat dengan konsentrat meterial terbaik yang membuat parfum lebih tahan lama serta penyebaran wanginya lebih bagus dan diracik oleh tim parfumery kami yang sudah berpengalaman lebih dari 20 tahun. Pilihan parfum yang tepat untuk tampil lebih elegan dan menawan. Aroma parfum jutaan bisa kamu miliki dengan harga terjangkau.\r\n\r\nDimohon untuk membaca deskripsi Produk terlebih dahulu.\r\n\r\n• Dibuat dengan raw material terbaik import Eropa.\r\n• Aromanya terinspirasi dengan brand parfum ternama.\r\n• Jaminan harga murah dan kualitas terbaik.\r\n• Kami telah menjual jutaan botol pertahun.\r\n• Tahan Lama, dengan ketahanan bisa sampai 12 jam.\r\n• 100% aman di kulit dan tidak membekas di pakaian.\r\n• Kami memiliki 500+ aroma parfum dengan kualitas terbaik.\r\n• Packaging double dengan Kardus dan bubble wrap, dijamin aman.\r\n• Garansi 100% wangi.\r\n\r\nNote :\r\n*Klaim garansi botol pecah sertakan video unboxing.\r\n*Pengiriman setiap hari kecuali Minggu dan Tanggal Merah.\r\n*untuk pembelian dibawah jam 2 sore masuk pengiriman hari ini, untuk pembelian di atas jam 2 sore masuk pengiriman besok.\r\n*Produk akan kami packing sebaik mungkin, tetapi apabila pecah di ekspedisi, maka di luar tanggung jawab kami.\r\n*Apabila ada kendala silahkan langsung menghubungi CS, dan kami akan dengan senang hati membantu.\r\n*Kami asumsikan anda sudah baca semua kebijakan kami saat beli.\r\n\r\nTerimakasih telah mengunjungi toko kami, selamat berbelanja dan nikmati berbagai varian produk kami. Jaminan Kepuasan Belanja 100%\r\nHappy Shopping :) !!', 0, 1, '2025-07-10 01:50:45', '2025-07-31 04:46:26', '2025-07-31 04:46:26'),
(5, 'Nagita Slavina', 'NGT', 'nagita-slavina', 'fisik', 5, 10, 0, 40000.00, 50000.00, 50.00, 'Secara umum memiliki aroma floral yang manis dan lembut, dengan nuansa bunga seperti mawar, melati, dan lavender—aura yang menenangkan dan feminim, \r\nSering disebut memiliki kesan “soft” namun tetap “manis–mevahy”, cocok untuk penggunaan sehari-hari di siang maupun malam hari ringan ,', 0, 1, '2025-07-10 02:08:52', '2025-08-10 06:54:55', NULL),
(6, 'Taylor Swift', 'TYS', 'taylor-swift', 'fisik', 5, 10, 0, 50000.00, 55000.00, 50.00, 'Refill wangi Taylor Swift terutama mengedepankan aroma woodsy-spicy ala Tom Ford Santal Blush atau gaya klasiknya dengan nuansa buah-bunga manis feminin dari Wonderstruck/Taylor by Taylor. Cocok untuk kamu yang ingin menghadirkan kesan elegan atau manis-nostalgia ala Taylor dengan budget hemat.', 0, 1, '2025-07-10 02:14:46', '2025-08-15 06:37:19', NULL),
(7, 'Sweet Vanilla Sugar', 'SVS', 'sweet-vanilla-sugar', 'fisik', 5, 14, 0, 50000.00, 55000.00, 50.00, 'Manis, hangat, dan menggoda. Perpaduan vanilla, caramel, dan almond menciptakan aroma yang menyenangkan seperti permen mewah. Cocok untuk wanita yang ingin tampil manja namun tetap classy. Wanginya tahan lama dan cocok dipakai di cuaca dingin.', 0, 1, '2025-07-10 02:20:16', '2025-08-10 05:34:47', NULL),
(8, 'Savage Night', 'SVN', 'savage-night', 'fisik', 2, 15, 0, 50000.00, 60000.00, 50.00, 'Inspirasi dari aroma segar dan spicy yang tajam seperti Dior Sauvage. Parfum ini memadukan bergamot, black pepper, dan cedarwood. Cocok untuk pria aktif yang ingin tampil segar dan percaya diri sepanjang hari.', 0, 1, '2025-07-10 02:22:49', '2025-08-10 06:56:25', NULL),
(9, 'Midnight Wood', 'MDW', 'midnight-wood', 'fisik', 2, 10, 0, 50000.00, 55000.00, 50.00, 'Aroma kayu yang dalam dan tenang, berpadu dengan sedikit oud dan vetiver. “Midnight Wood” memberikan kesan maskulin misterius, cocok untuk penggunaan malam hari atau suasana formal.', 0, 1, '2025-07-10 02:25:13', '2025-07-31 04:46:43', '2025-07-31 04:46:43'),
(10, 'Vanilla Musk', 'VNM', 'vanilla-musk', 'fisik', 1, 0, 0, 50000.00, 55000.00, 50.00, 'Aroma manis yang tidak terlalu feminin, dengan campuran vanilla dan white musk yang bersih. Cocok untuk kamu yang ingin tampil simpel namun tetap wangi.', 0, 1, '2025-07-10 02:27:58', '2025-08-15 06:39:41', NULL),
(11, 'Cashmere Essence', 'CME', 'cashmere-essence', 'fisik', 1, 13, 0, 50000.00, 60000.00, 50.00, 'Wewangian mewah dengan sentuhan lembut seperti kain cashmere. Kombinasi floral, musk, dan sedikit powdery membuatnya nyaman dipakai siapa saja.', 0, 1, '2025-07-10 02:30:28', '2025-08-10 06:44:43', NULL),
(12, 'Lavender', 'LVD', 'lavender', 'fisik', 1, 11, 0, 50000.00, 55000.00, 50.00, 'Lavender dengan aroma smoky dan earthy menciptakan wewangian yang tenang dan menenangkan. Cocok untuk pria dan wanita yang menyukai aroma natural.', 0, 1, '2025-07-10 02:33:23', '2025-08-08 07:40:18', '2025-08-08 07:40:18'),
(13, 'Avril Lavigne Forbbiden Rose', 'AFR', 'avril-lavigne-forbbiden-rose', 'fisik', 1, 14, 0, 600000.00, 50000.00, 50.00, 'Avril Lavigne Forbidden Rose adalah parfum beraroma floral fruity yang memadukan kesegaran apel merah, anggunya bunga teratai, dan sentuhan lembut kayu cendana. Didesain untuk wanita yang percaya diri, misterius, dan berjiwa bebas, aroma ini menghadirkan keseimbangan antara manis, segar, dan sedikit sensual, cocok digunakan untuk aktivitas siang maupun malam.', 0, 1, '2025-08-12 12:57:03', '2025-08-15 00:23:29', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('3kfwsOJhO6LMiqBqeUA7oPBZW3qOQygJC6xBl5iI', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQTdSR2dyY1hTRWVQdjhRSU5XN3FDMmJpNENFaVVPeGZ6UXh3dXI5ZyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9mb3Jnb3QtcGFzc3dvcmQiO319', 1755443432);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `gambar_produk`
--
ALTER TABLE `gambar_produk`
  ADD PRIMARY KEY (`id`),
  ADD KEY `gambar_produk_produk_id_foreign` (`produk_id`);

--
-- Indeks untuk tabel `item_pesanan`
--
ALTER TABLE `item_pesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `item_pesanan_pesanan_id_foreign` (`pesanan_id`),
  ADD KEY `item_pesanan_produk_id_foreign` (`produk_id`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kategori_produk`
--
ALTER TABLE `kategori_produk`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kategori_produk_slug_unique` (`slug`),
  ADD KEY `kategori_produk_kategori_induk_id_foreign` (`kategori_induk_id`);

--
-- Indeks untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `keranjang_pengguna_id_foreign` (`pengguna_id`),
  ADD KEY `keranjang_produk_id_foreign` (`produk_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pelanggan_pengguna_id_foreign` (`pengguna_id`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pembayaran_kode_pembayaran_unique` (`kode_pembayaran`),
  ADD KEY `pembayaran_pesanan_id_foreign` (`pesanan_id`);

--
-- Indeks untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pengguna_email_unique` (`email`);

--
-- Indeks untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pesanan_kode_pesanan_unique` (`kode_pesanan`),
  ADD KEY `pesanan_pengguna_id_foreign` (`pengguna_id`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `produk_kode_sku_unique` (`kode_sku`),
  ADD UNIQUE KEY `produk_slug_unique` (`slug`),
  ADD KEY `produk_kategori_id_foreign` (`kategori_id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `gambar_produk`
--
ALTER TABLE `gambar_produk`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT untuk tabel `item_pesanan`
--
ALTER TABLE `item_pesanan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kategori_produk`
--
ALTER TABLE `kategori_produk`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `gambar_produk`
--
ALTER TABLE `gambar_produk`
  ADD CONSTRAINT `gambar_produk_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `item_pesanan`
--
ALTER TABLE `item_pesanan`
  ADD CONSTRAINT `item_pesanan_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `item_pesanan_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `kategori_produk`
--
ALTER TABLE `kategori_produk`
  ADD CONSTRAINT `kategori_produk_kategori_induk_id_foreign` FOREIGN KEY (`kategori_induk_id`) REFERENCES `kategori_produk` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  ADD CONSTRAINT `keranjang_pengguna_id_foreign` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `keranjang_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD CONSTRAINT `pelanggan_pengguna_id_foreign` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `pesanan_pengguna_id_foreign` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_produk` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
