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
        Schema::create('barangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('UserID')->constrained('users');
            $table->string('BarangNama');
            $table->string('BarangKategori')->nullable();
            $table->integer('BarangHarga');
            $table->integer('BarangStok')->default(0);
            $table->string('BarangGambar')->nullable();
            $table->text('BarangDeskripsi')->nullable();
            $table->text('BarangValidasiAdmin')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};
