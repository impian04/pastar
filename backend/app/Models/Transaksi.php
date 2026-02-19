<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;
    protected $fillable = [
        'UserID',
        'BarangID',
        'PaymentID',
        'TransaksiNomorInvoice',
        'TransaksiStatus',
        'TransaksiJumlah',
        'TransaksiTotalHarga',
        'TransaksiAlamatPengiriman',
        'TransaksiNamaPenerima',
        'TransaksiTeleponPenerima',
        'TransaksiTipePembayaran',
        'TransaksiGambarBuktiPembayaran',
        'TransaksiKomentar',
        'TransaksiRating'
    ];

    // Relasi ke Payment
    public function payment()
    {
        return $this->belongsTo(Payment::class, 'PaymentID');
    }

    // Relasi ke Barang
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'BarangID');
    }

    // Relasi ke User (pembeli)
    public function user()
    {
        return $this->belongsTo(User::class, 'UserID');
    }
}
