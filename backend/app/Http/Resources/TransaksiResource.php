<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransaksiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'TransaksiID' => $this->id,
            'TransaksiNomorInvoice' => $this->TransaksiNomorInvoice,
            'TransaksiStatus' => $this->TransaksiStatus,
            'TransaksiJumlah' => $this->TransaksiJumlah,
            'TransaksiTotalHarga' => $this->TransaksiTotalHarga,
            'TransaksiAlamatPengiriman' => $this->TransaksiAlamatPengiriman,
            'TransaksiNamaPenerima' => $this->TransaksiNamaPenerima,
            'TransaksiTeleponPenerima' => $this->TransaksiTeleponPenerima,
            'TransaksiTipePembayaran' => $this->TransaksiTipePembayaran,
            'TransaksiGambarBuktiPembayaran' => $this->TransaksiGambarBuktiPembayaran ? asset('storage/statustransaksi/' . $this->TransaksiGambarBuktiPembayaran) : null,
            'TransaksiKomentar' => $this->TransaksiKomentar,
            'TransaksiRating' => $this->TransaksiRating,
            'BarangID' => $this->BarangID,
            'UserID' => $this->UserID,
            'barang' => new BarangResource($this->whenLoaded('barang')),
            'pembeli' => new UserResource($this->whenLoaded('user')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
