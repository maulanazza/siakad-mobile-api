<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMahasiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('mahasiswa');

        return [
            'nim' => 'sometimes|string|unique:mahasiswa,nim,' . $id,
            'nama' => 'sometimes|string|max:255',
            'tempat_lahir' => 'sometimes|string|max:255',
            'tanggal_lahir' => 'sometimes|date',
            'jenis_kelamin' => 'sometimes|in:L,P',
            'alamat' => 'sometimes|string',
            'no_hp' => 'sometimes|string|max:20',
            'email' => 'sometimes|email|unique:mahasiswa,email,' . $id,
            'prodi' => 'sometimes|string|max:255',
            'fakultas' => 'sometimes|string|max:255',
            'angkatan' => 'sometimes|integer',
            'agama' => 'sometimes|string|max:50',
            'status' => 'sometimes|string|max:50',
            'nama_ayah' => 'sometimes|string|max:255',
            'nama_ibu' => 'sometimes|string|max:255',
            'role' => 'sometimes|string|max:50',
            'user_id' => 'nullable|exists:users,id',
        ];
    }
}
