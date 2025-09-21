<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProdukdekorTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('produkdekor', function (Blueprint $table) {
            $table->id(); // Kolom ID otomatis
            $table->string('gambar'); // Menyimpan path gambar
            $table->string('judul_produk'); // Menyimpan judul produk
            $table->text('deskripsi'); // Menyimpan deskripsi produk
            $table->timestamps(); // Kolom created_at dan updated_at otomatis
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('produkdekor');
    }
}
