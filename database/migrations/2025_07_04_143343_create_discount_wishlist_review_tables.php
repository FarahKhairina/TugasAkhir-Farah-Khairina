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
        // 1. Buat tabel kupon_diskon (tabel independen)
        Schema::create('kupon_diskon', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 50)->unique();
            $table->string('nama', 100);
            $table->enum('jenis', ['persentase', 'nominal']);
            $table->decimal('nilai', 10, 2);
            $table->decimal('minimal_pembelian', 12, 2)->nullable();
            $table->decimal('maksimal_diskon', 12, 2)->nullable();
            $table->dateTime('tanggal_mulai');
            $table->dateTime('tanggal_berakhir');
            $table->integer('kuota')->nullable();
            $table->integer('digunakan')->default(0);
            $table->boolean('status')->default(true);
            $table->text('deskripsi')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. Buat tabel wishlist
        Schema::create('wishlist', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pengguna_id');
            $table->unsignedBigInteger('produk_id');
            $table->timestamps();

            // Foreign keys
            $table->foreign('pengguna_id')
                  ->references('id')
                  ->on('pengguna')
                  ->onDelete('cascade');
                  
            $table->foreign('produk_id')
                  ->references('id')
                  ->on('produk')
                  ->onDelete('cascade');

            // Unique constraint untuk mencegah duplikasi
            $table->unique(['pengguna_id', 'produk_id']);
        });

        // 3. Buat tabel ulasan_produk
        Schema::create('ulasan_produk', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('produk_id');
            $table->unsignedBigInteger('pengguna_id');
            $table->unsignedBigInteger('pesanan_id');
            $table->tinyInteger('rating')->unsigned(); // 1-5
            $table->text('ulasan')->nullable();
            $table->string('judul', 150)->nullable();
            $table->boolean('is_approved')->default(false);
            $table->timestamps();

            // Foreign keys
            $table->foreign('produk_id')
                  ->references('id')
                  ->on('produk')
                  ->onDelete('cascade');
                  
            $table->foreign('pengguna_id')
                  ->references('id')
                  ->on('pengguna')
                  ->onDelete('cascade');
                  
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
        Schema::dropIfExists('ulasan_produk');
        Schema::dropIfExists('wishlist');
        Schema::dropIfExists('kupon_diskon');
    }
};