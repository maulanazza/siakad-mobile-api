<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FuzzyResult extends Model
{
    protected $table = 'fuzzy_results';

    protected $fillable = [
        'mahasiswa_id',
        'kehadiran',
        'nilai_tugas',
        'keaktifan_diskusi',
        'hasil_fuzzy',
        'kategori',
    ];

    protected $casts = [
        'kehadiran'         => 'float',
        'nilai_tugas'       => 'float',
        'keaktifan_diskusi' => 'float',
        'hasil_fuzzy'       => 'float',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }
}
