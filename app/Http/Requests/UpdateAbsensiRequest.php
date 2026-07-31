<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAbsensiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'krs_id' => 'sometimes|exists:krs,id',
            'tanggal' => 'sometimes|date',
            'status_kehadiran' => 'sometimes|in:Hadir,Izin,Sakit,Alpa',
        ];
    }
}
