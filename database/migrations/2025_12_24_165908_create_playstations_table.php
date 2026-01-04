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
        Schema::create('playstations', function (Blueprint $table) {
            $table->id();
            $table->string('kode_ps')->unique(); // Kode unik PlayStation
            $table->enum('jenis_ps', ['PS3', 'PS4', 'PS5']); // Jenis PlayStation
            $table->enum('status', ['Tersedia', 'Disewa'])->default('Tersedia'); // Status ketersediaan
            $table->decimal('harga_per_jam', 10, 2); // Harga sewa per jam
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('playstations');
    }
};
