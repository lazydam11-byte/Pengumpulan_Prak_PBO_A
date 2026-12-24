<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BukuResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'isbn' => $this->isbn,
            'judul' => $this->judul,
            'penulis' => $this->penulis,
            'tahun' => $this->tahun,
            'jumlah_eksemplar' => $this->jumlah_eksemplar,
            'bahasa' => $this->bahasa,
            'status' => $this->status?->value ?? $this->status,
            'tersedia' => $this->tersedia(),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
