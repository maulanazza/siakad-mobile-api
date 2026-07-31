<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDosenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_dosen' => 'required|string|max:255',
            'nidn' => 'required|string|unique:dosens,nidn',
            'program_studi' => 'required|string|max:255',
        ];
    }
}
