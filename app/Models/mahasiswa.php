<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';

    protected $fillable = [
        'nim',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'no_hp',
        'email',
        'prodi',
        'fakultas',
        'angkatan',
        'agama',
        'status',
        'nama_ayah',
        'nama_ibu',
        'role',
        'user_id',
    ];

    public function user() {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function krs() {
        return $this->hasMany(Krs::class);
    }
}