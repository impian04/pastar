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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('UserID')->constrained('users');
            $table->string('PaymentNomor')->unique(); // Payment group number
            $table->integer('PaymentTotalHarga'); // Total dari semua transaksi
            $table->string('PaymentStatus')->default('Pending'); // Pending, Paid, Cancelled
            $table->string('PaymentTipePembayaran')->nullable();
            $table->string('PaymentGambarBukti')->nullable(); // Satu bukti untuk semua transaksi
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
