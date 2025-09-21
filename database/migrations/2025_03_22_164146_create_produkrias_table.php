<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('produkrias', function (Blueprint $table) {
            $table->id(); // Primary key, auto-increment
            $table->string('judul_produk'); // Kolom untuk judul produk rias
            $table->text('deskripsi'); // Kolom deskripsi produk
            $table->string('gambar'); // Menyimpan nama file gambar
            $table->timestamps(); // Untuk created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('produkrias');
    }
};
