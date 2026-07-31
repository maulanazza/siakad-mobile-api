<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreKrsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mahasiswa_id' => 'required|exists:mahasiswa,id',
            'jadwal_kuliah_id' => 'required|exists:jadwal_kuliahs,id',
            'semester' => 'required|string|max:20',
            'tahun_ajaran' => 'required|string|max:20',
        ];
    }
}
