<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model {
    protected $table = 'ruangans';
    protected $fillable = ['nama_ruangan', 'kapasitas'];

    public function jadwalKuliahs()
    {
        return $this->hasMany(JadwalKuliah::class);
    }
}