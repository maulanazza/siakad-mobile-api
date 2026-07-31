<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHakAksesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('hak_akses');

        return [
            'nama_role' => 'sometimes|string|max:100|unique:hak_akses,nama_role,' . $id,
            'deskripsi' => 'sometimes|string',
        ];
    }
}
