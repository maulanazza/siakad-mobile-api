<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDosenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('dosen');

        return [
            'nama_dosen' => 'sometimes|string|max:255',
            'nidn' => 'sometimes|string|unique:dosens,nidn,' . $id,
            'program_studi' => 'sometimes|string|max:255',
        ];
    }
}
