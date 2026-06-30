<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model {
    protected $table = 'nilais';
    protected $fillable = ['krs_id', 'tugas', 'uts', 'uas', 'nilai_akhir', 'grade'];

    public function krs() { return $this->belongsTo(Krs::class); }
}