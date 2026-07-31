<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DosenResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama_dosen' => $this->nama_dosen,
            'nidn' => $this->nidn,
            'program_studi' => $this->program_studi,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
