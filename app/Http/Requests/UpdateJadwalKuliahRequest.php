<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJadwalKuliahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mata_kuliah_id' => 'sometimes|exists:mata_kuliahs,id',
            'dosen_id' => 'sometimes|exists:dosens,id',
            'ruangan_id' => 'sometimes|exists:ruangans,id',
            'hari' => 'sometimes|string|max:20',
            'jam_mulai' => 'sometimes|date_format:H:i',
            'jam_selesai' => 'sometimes|date_format:H:i|after:jam_mulai',
        ];
    }
}
