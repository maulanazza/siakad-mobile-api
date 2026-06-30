<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class JadwalKuliah extends Model {
    protected $table = 'jadwal_kuliahs';
    protected $fillable = ['mata_kuliah_id', 'dosen_id', 'ruangan_id', 'hari', 'jam_mulai', 'jam_selesai'];

    public function mataKuliah() { return $this->belongsTo(MataKuliah::class); }
    public function dosen()      { return $this->belongsTo(Dosen::class); }
    public function ruangan()    { return $this->belongsTo(Ruangan::class); }
    public function krs()        { return $this->hasMany(Krs::class); }
}
