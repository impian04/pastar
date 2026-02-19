<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'UserID', 'BarangNama', 'BarangKategori', 'BarangHarga', 'BarangStok', 'BarangGambar', 'BarangDeskripsi', 'BarangValidasiAdmin'
    ];

    // Relasi ke User (penjual)
    public function user()
    {
        return $this->belongsTo(User::class, 'UserID');
    }

    // Relasi ke Transaksi
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'BarangID');
    }
}
