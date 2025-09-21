<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
    $table->id();
    $table->string('nama');
    $table->date('tanggal_acara');
    $table->text('alamat');
    $table->text('catatan')->nullable();
    $table->foreignId('produkdekor_id')->nullable()->constrained('produkdekor')->onDelete('cascade');
    $table->foreignId('produkrias_id')->nullable()->constrained('produkrias')->onDelete('cascade');


    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
