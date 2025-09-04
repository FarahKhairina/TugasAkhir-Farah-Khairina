<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        // 1. Buat tabel pesanan
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pesanan', 50)->unique();
            $table->unsignedBigInteger('pengguna_id');
            $table->decimal('total_harga', 12, 2);
            $table->decimal('total_diskon', 12, 2)->default(0.00);
            $table->decimal('ongkos_kirim', 12, 2)->default(0.00);
            $table->decimal('total_akhir', 12, 2);
            $table->enum('status', [
                'menunggu_pembayaran',
                'diproses',
                'dikirim',
                'selesai',
                'dibatalkan'
            ])->default('menunggu_pembayaran');
            $table->string('metode_pembayaran', 50)->nullable();
            $table->text('alamat_pengiriman');
            $table->text('catatan')->nullable();
            $table->timestamp('waktu_pembayaran')->nullable();
            $table->timestamp('waktu_pengiriman')->nullable();
            $table->timestamp('waktu_selesai')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Foreign key ke pengguna
            $table->foreign('pengguna_id')
                  ->references('id')
                  ->on('pengguna')
                  ->onDelete('cascade');
        });

        // 2. Buat tabel item_pesanan
        Schema::create('item_pesanan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pesanan_id');
            $table->unsignedBigInteger('produk_id')->nullable(); // Harus nullable jika menggunakan onDelete('set null')
            $table->string('nama_produk', 255);
            $table->integer('jumlah');
            $table->decimal('harga_satuan', 12, 2);
            $table->decimal('diskon_satuan', 5, 2)->default(0.00);
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();

            // Foreign key ke pesanan dan produk
            $table->foreign('pesanan_id')
                  ->references('id')
                  ->on('pesanan')
                  ->onDelete('cascade');
                  
            $table->foreign('produk_id')
                ->references('id')
                ->on('produk')
                ->onDelete('set null'); // Pastikan ini konsisten dengan kebutuhan bisnis

         });

        // 3. Buat tabel pembayaran
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pesanan_id');
            $table->string('kode_pembayaran', 50)->unique();
            $table->string('metode', 50);
            $table->decimal('jumlah', 12, 2);
            $table->enum('status', [
                'pending',
                'berhasil',
                'gagal',
                'dikembalikan'
            ])->default('pending');
            $table->string('kode_transaksi', 100)->nullable();
            $table->text('data_response')->nullable();
            $table->string('bukti_pembayaran')->nullable();
            $table->timestamps();

            // Foreign key ke pesanan
            $table->foreign('pesanan_id')
                  ->references('id')
                  ->on('pesanan')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        // Urutan drop harus dibalik
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('item_pesanan');
        Schema::dropIfExists('pesanan');
    }
};
