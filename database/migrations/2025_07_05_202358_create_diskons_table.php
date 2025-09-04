<?php
// database/migrations/[timestamp]_create_diskons_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('diskon', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('produk_id');
            $table->decimal('persentase_diskon', 5, 2);
            $table->dateTime('tanggal_mulai_diskon');
            $table->dateTime('tanggal_berakhir_diskon');
            $table->timestamps();
            
            // Foreign key ke produk
            $table->foreign('produk_id')
                  ->references('id')
                  ->on('produk')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('diskons');
    }
};