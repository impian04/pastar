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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('UserNama');
            $table->string('UserNamaToko')->nullable();
            $table->string('UserRole');
            $table->string('UserBuyerStatus')->default('None');
            $table->string('UserSellerStatus')->default('None');
            $table->string('UserEmail')->nullable();
            $table->string('UserPassword');
            $table->string('UserNomorTelepon')->nullable();
            $table->string('UserAlamat')->nullable();
            $table->string('UserGambar')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
