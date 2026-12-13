<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TipeKamarResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tipe' => $this->tipe,
            'ukuran' => $this->ukuran,
            'harga' => (int) $this->harga,
            'fasilitas' => $this->fasilitas,
            'deskripsi' => $this->deskripsi,
        ];
    }
}
