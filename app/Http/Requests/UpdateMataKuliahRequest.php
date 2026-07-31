<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMataKuliahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('mata_kuliah');

        return [
            'kode_matkul' => 'sometimes|string|unique:mata_kuliahs,kode_matkul,' . $id,
            'nama_matkul' => 'sometimes|string|max:255',
            'sks' => 'sometimes|integer|min:1|max:6',
            'semester' => 'sometimes|integer|min:1',
        ];
    }
}
