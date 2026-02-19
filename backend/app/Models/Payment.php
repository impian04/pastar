<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'UserID',
        'PaymentNomor',
        'PaymentTotalHarga',
        'PaymentStatus',
        'PaymentTipePembayaran',
        'PaymentGambarBukti',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class, 'UserID');
    }

    // Relasi ke Transaksi (one-to-many)
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'PaymentID');
    }
}
