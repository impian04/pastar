<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'UserID' => $this->id,
            'UserNama' => $this->UserNama,
            'UserEmail' => $this->UserEmail,
            'UserRole' => $this->UserRole,
            'UserNomorTelepon' => $this->UserNomorTelepon,
            'UserAlamat' => $this->UserAlamat,
            'UserGambar' => $this->UserGambar ? asset('storage/users/' . $this->UserGambar) : null,
            'UserNamaToko' => $this->UserNamaToko,
            'UserSellerStatus' => $this->UserSellerStatus,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
