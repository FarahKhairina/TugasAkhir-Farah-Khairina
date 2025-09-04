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
        Schema::create('keranjang', function (Blueprint $table) {
            $table->id();
            
            // Foreign keys
            $table->unsignedBigInteger('pengguna_id');
            $table->unsignedBigInteger('produk_id');
            
            // Data produk snapshot (untuk menjaga konsistensi jika produk diubah)
            $table->string('nama_produk', 255);
            $table->decimal('harga_produk', 12, 2);
            $table->decimal('harga_diskon', 12, 2)->nullable();
            $table->string('gambar_produk')->nullable();
            
            // Jumlah dan subtotal
            $table->integer('jumlah')->default(1);
            $table->decimal('subtotal', 12, 2)->storedAs('(CASE WHEN harga_diskon IS NOT NULL THEN harga_diskon ELSE harga_produk END) * jumlah');
            
            // Metadata
            $table->json('variasi')->nullable()->comment('Pilihan variasi produk seperti warna, ukuran');
            $table->text('catatan')->nullable();
            
            // Timestamps
            $table->timestamps();
            $table->timestamp('expires_at')->nullable()->comment('Waktu kadaluarsa item keranjang');

            // Foreign key constraints
            $table->foreign('pengguna_id')
                  ->references('id')
                  ->on('pengguna')
                  ->onDelete('cascade');
                  
            $table->foreign('produk_id')
                  ->references('id')
                  ->on('produk')
                  ->onDelete('cascade');

            // Unique constraint untuk mencegah duplikasi
            $table->unique(['pengguna_id', 'produk_id', 'variasi']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('keranjang');
    }
};