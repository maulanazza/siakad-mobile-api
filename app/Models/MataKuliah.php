<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model {
    protected $table = 'mata_kuliahs';
    protected $fillable = ['kode_matkul', 'nama_matkul', 'sks', 'semester'];

    public function jadwalKuliahs() {
        return $this->hasMany(JadwalKuliah::class);
    }
}