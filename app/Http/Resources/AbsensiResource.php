<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AbsensiResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'krs_id' => $this->krs_id,
            'tanggal' => $this->tanggal,
            'status_kehadiran' => $this->status_kehadiran,
            'krs' => new KrsResource($this->whenLoaded('krs')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
