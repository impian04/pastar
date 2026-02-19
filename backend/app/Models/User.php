<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Auth\Authenticatable;
use Illuminate\Foundation\Auth\User as AuthenticatableBase;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends AuthenticatableBase implements AuthenticatableContract
{
    use HasFactory, HasApiTokens, Notifiable, Authenticatable;

    protected $fillable = [
        'UserNama',
        'UserRole',
        'UserSellerStatus',
        'UserEmail',
        'UserPassword',
        'UserAlamat',
        'UserGambar',
        'UserNamaToko',
        'UserNomorTelepon',
    ];

    protected $hidden = [
        'UserPassword',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function getAuthPassword()
    {
        return $this->UserPassword;
    }

    // Relasi ke Barang (untuk penjual)
    public function barangs()
    {
        return $this->hasMany(Barang::class, 'UserID');
    }

    // Relasi ke Transaksi (untuk pembeli)
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'UserID');
    }
}

