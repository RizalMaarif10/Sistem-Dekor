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
        Schema::create('hubungikami', function (Blueprint $table) {
            $table->id(); // Primary key dengan auto-increment
            $table->string('nama'); // Kolom untuk nama
            $table->string('email'); // Kolom untuk email
            $table->text('pesan'); // Kolom untuk pesan
            $table->timestamps(); // Kolom 'created_at' dan 'updated_at'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hubungikami');
    }
};
