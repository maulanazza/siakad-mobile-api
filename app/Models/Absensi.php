<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model {
    protected $table = 'absensis';
    protected $fillable = ['krs_id', 'tanggal', 'status_kehadiran'];

    public function krs() { return $this->belongsTo(Krs::class); }
}