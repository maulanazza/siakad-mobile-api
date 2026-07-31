<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreHakAksesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_role' => 'required|string|max:100|unique:hak_akses,nama_role',
            'deskripsi' => 'required|string',
        ];
    }
}
