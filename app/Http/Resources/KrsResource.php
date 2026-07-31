<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KrsResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'mahasiswa_id' => $this->mahasiswa_id,
            'jadwal_kuliah_id' => $this->jadwal_kuliah_id,
            'semester' => $this->semester,
            'tahun_ajaran' => $this->tahun_ajaran,
            'mahasiswa' => new MahasiswaResource($this->whenLoaded('mahasiswa')),
            'jadwal_kuliah' => new JadwalKuliahResource($this->whenLoaded('jadwalKuliah')),
            'absensis' => AbsensiResource::collection($this->whenLoaded('absensis')),
            'nilai' => new NilaiResource($this->whenLoaded('nilai')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
