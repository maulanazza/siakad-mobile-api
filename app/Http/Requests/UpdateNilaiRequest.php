<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNilaiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tugas' => 'sometimes|numeric|min:0|max:100',
            'uts' => 'sometimes|numeric|min:0|max:100',
            'uas' => 'sometimes|numeric|min:0|max:100',
        ];
    }
}
