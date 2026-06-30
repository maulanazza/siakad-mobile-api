<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Krs extends Model
{
    protected $table = 'krs';

    protected $fillable = [
        'mahasiswa_id',
        'jadwal_kuliah_id',
        'semester',
        'tahun_ajaran',
    ];

    public function mahasiswa() {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function jadwalKuliah() {
        return $this->belongsTo(JadwalKuliah::class);
    }

    public function absensis() {
        return $this->hasMany(Absensi::class);
    }

    public function nilai() {
        return $this->hasOne(Nilai::class);
    }
}