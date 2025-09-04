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
        // 1. Buat tabel kategori_produk terlebih dahulu (tabel independen)
        Schema::create('kategori_produk', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('slug')->unique();
            $table->text('deskripsi')->nullable();
            $table->unsignedBigInteger('kategori_induk_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. Buat tabel produk yang memiliki relasi ke kategori_produk
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 255);
            $table->string('kode_sku', 50)->unique();
            $table->string('slug')->unique();
            $table->enum('tipe', ['fisik', 'digital'])->default('fisik');
            $table->unsignedBigInteger('kategori_id');
            $table->integer('stok')->default(0);
            $table->decimal('harga_beli', 12, 2);
            $table->decimal('harga_jual', 12, 2);
            $table->decimal('persentase_diskon', 5, 2)->default(0.00);
            $table->dateTime('tanggal_mulai_diskon')->nullable();
            $table->dateTime('tanggal_berakhir_diskon')->nullable();
            $table->decimal('berat', 10, 2)->nullable()->comment('dalam gram');
            $table->string('dimensi', 50)->nullable()->comment('format: panjangxlebarxtinggi (cm)');
            $table->text('deskripsi')->nullable();
            $table->boolean('is_unggulan')->default(false);
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
            $table->softDeletes();

            // Foreign key ke kategori_produk
            $table->foreign('kategori_id')
                  ->references('id')
                  ->on('kategori_produk')
                  ->onDelete('cascade');
        });

        // 3. Buat tabel gambar_produk yang memiliki relasi ke produk
        Schema::create('gambar_produk', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('produk_id');
            $table->string('url_gambar');
            $table->string('alt_text', 255)->nullable();
            $table->integer('urutan')->default(1);
            $table->boolean('is_utama')->default(false);
            $table->timestamps();

            // Foreign key ke produk
            $table->foreign('produk_id')
                  ->references('id')
                  ->on('produk')
                  ->onDelete('cascade');
        });

        // Tambahkan foreign key untuk kategori_induk_id (self-referencing)
        Schema::table('kategori_produk', function (Blueprint $table) {
            $table->foreign('kategori_induk_id')
                  ->references('id')
                  ->on('kategori_produk')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        // Harus diurutkan secara terbalik dari pembuatan
        Schema::table('kategori_produk', function (Blueprint $table) {
            $table->dropForeign(['kategori_induk_id']);
        });
        
        Schema::dropIfExists('gambar_produk');
        Schema::dropIfExists('produk');
        Schema::dropIfExists('kategori_produk');
    }
};