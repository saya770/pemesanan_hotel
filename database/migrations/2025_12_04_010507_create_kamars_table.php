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
        Schema::create('kamars', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_kamar')->unique();
            $table->enum('tipe_kamar', ['Single', 'Double', 'Suite']);
            $table->decimal('harga_per_malam', 8, 2);
            $table->json('fasilitas')->nullable();
            $table->string('image_path')->nullable();
            $table->enum('status', ['tersedia', 'terisi', 'dipesan'])->default('tersedia');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kamars');
    }
};
