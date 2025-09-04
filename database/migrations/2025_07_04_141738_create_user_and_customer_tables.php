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
        // 1. Buat tabel pengguna terlebih dahulu
        Schema::create('pengguna', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('email', 100)->unique();
            $table->timestamp('email_terverifikasi')->nullable();
            $table->string('password');
            $table->enum('peran', ['admin', 'penjual', 'pelanggan'])->default('pelanggan');
            $table->string('telepon', 20)->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. Buat tabel pelanggan yang terkait dengan pengguna
        Schema::create('pelanggan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pengguna_id');
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['pria', 'wanita', 'lainnya'])->nullable();
            $table->string('telepon', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->text('alamat_alternatif')->nullable();
            $table->string('foto_profil')->nullable();
            $table->string('provinsi')->nullable();
            $table->string('kota')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('kode_pos', 10)->nullable();
            $table->timestamps();

            // Foreign key ke tabel pengguna
            $table->foreign('pengguna_id')
                  ->references('id')
                  ->on('pengguna')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        // Urutan drop harus dibalik
        Schema::dropIfExists('pelanggan');
        Schema::dropIfExists('pengguna');
    }
};