<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKrsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mahasiswa_id' => 'sometimes|exists:mahasiswa,id',
            'jadwal_kuliah_id' => 'sometimes|exists:jadwal_kuliahs,id',
            'semester' => 'sometimes|string|max:20',
            'tahun_ajaran' => 'sometimes|string|max:20',
        ];
    }
}
