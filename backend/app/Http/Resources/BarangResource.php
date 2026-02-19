<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BarangResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'BarangID' => $this->id,
            'BarangNama' => $this->BarangNama,
            'BarangKategori' => $this->BarangKategori,
            'BarangHarga' => $this->BarangHarga,
            'BarangStok' => $this->BarangStok,
            'BarangDeskripsi' => $this->BarangDeskripsi,
            'BarangGambar' => $this->BarangGambar ? asset('storage/barangs/' . $this->BarangGambar) : null,
            'BarangValidasiAdmin' => $this->BarangValidasiAdmin,
            'UserID' => $this->UserID,
            'seller' => new UserResource($this->whenLoaded('user')),
            'rating_average' => $this->whenLoaded('transaksis', function () {
                $ratings = $this->transaksis->where('TransaksiRating', '!=', null);
                return $ratings->count() > 0 ? round($ratings->avg('TransaksiRating'), 1) : 0;
            }),
            'review_count' => $this->whenLoaded('transaksis', function () {
                return $this->transaksis->where('TransaksiRating', '!=', null)->count();
            }),
            'jumlah_terjual' => $this->whenLoaded('transaksis', function () {
                return $this->transaksis->where('TransaksiStatus', 'Completed')->sum('TransaksiJumlah');
            }),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
