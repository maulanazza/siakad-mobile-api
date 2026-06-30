<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Dosen extends Model {
    protected $table = 'dosens';
    protected $fillable = ['nama_dosen', 'nidn', 'program_studi'];

    public function jadwalKuliahs() {
        return $this->hasMany(JadwalKuliah::class);
    }
}