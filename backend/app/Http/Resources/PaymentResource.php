<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'PaymentID' => $this->id,
            'UserID' => $this->UserID,
            'PaymentNomor' => $this->PaymentNomor,
            'PaymentTotalHarga' => $this->PaymentTotalHarga,
            'PaymentStatus' => $this->PaymentStatus,
            'PaymentTipePembayaran' => $this->PaymentTipePembayaran,
            'PaymentGambarBukti' => $this->PaymentGambarBukti ? asset('storage/statustransaksi/' . $this->PaymentGambarBukti) : null,
            'transaksis' => TransaksiResource::collection($this->whenLoaded('transaksis')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
