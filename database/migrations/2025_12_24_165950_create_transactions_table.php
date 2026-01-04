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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('playstation_id')->constrained('playstations')->onDelete('cascade'); // Relasi ke PlayStation
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade'); // Relasi ke Customer
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Kasir yang input transaksi
            $table->date('tanggal_sewa'); // Tanggal sewa mulai
            $table->date('tanggal_selesai')->nullable(); // Tanggal sewa selesai
            $table->time('jam_mulai'); // Jam mulai sewa
            $table->time('jam_selesai')->nullable(); // Jam selesai (diisi saat transaksi selesai)
            $table->integer('durasi')->nullable(); // Durasi dalam menit (auto-calculated)
            $table->decimal('total_biaya', 10, 2)->nullable(); // Total biaya (auto-calculated)
            $table->enum('status', ['Aktif', 'Selesai'])->default('Aktif'); // Status transaksi
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
