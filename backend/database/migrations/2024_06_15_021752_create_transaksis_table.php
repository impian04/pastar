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
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('UserID')->constrained('users');
            $table->foreignId('BarangID')->constrained('barangs');
            $table->string('TransaksiNomorInvoice')->unique();
            $table->string('TransaksiStatus');
            $table->integer('TransaksiJumlah');
            $table->integer('TransaksiTotalHarga');
            $table->text('TransaksiAlamatPengiriman')->nullable();
            $table->string('TransaksiNamaPenerima')->nullable();
            $table->string('TransaksiTeleponPenerima')->nullable();
            $table->string('TransaksiTipePembayaran')->nullable();
            $table->string('TransaksiGambarBuktiPembayaran')->nullable();
            $table->text('TransaksiKomentar')->nullable();
            $table->integer('TransaksiRating')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
