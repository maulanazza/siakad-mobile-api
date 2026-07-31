<?php

namespace App\Services;

class FuzzyService
{
    /*
    |--------------------------------------------------------------------------
    | Fuzzy Mamdani - Manajemen Belajar
    |--------------------------------------------------------------------------
    |
    | Variabel Input:
    |   1. Kehadiran (0-100)        → Rendah, Sedang, Tinggi
    |   2. Nilai Tugas (0-100)      → Rendah, Sedang, Tinggi
    |   3. Keaktifan Diskusi (0-100) → Rendah, Sedang, Tinggi
    |
    | Variabel Output:
    |   Skor Evaluasi Kelulusan (0-100) → Tidak Lulus, Perlu Perbaikan, Lulus, Sangat Lulus
    |
    | Metode Defuzzifikasi: Centroid (Center of Gravity)
    */

    private array $kehadiranSets = ['Rendah', 'Sedang', 'Tinggi'];
    private array $nilaiTugasSets = ['Rendah', 'Sedang', 'Tinggi'];
    private array $keaktifanSets = ['Rendah', 'Sedang', 'Tinggi'];
    private array $outputSets = ['Tidak Lulus', 'Perlu Perbaikan', 'Lulus', 'Sangat Lulus'];

    /**
     * Fungsi keanggotaan Kehadiran
     * Domain: [0, 100]
     *
     * Rendah  : Linear turun  → 1@x≤20, (60-x)/40 @20<x<60, 0@x≥60
     * Sedang  : Segitiga      → 0@x≤20, (x-20)/30 @20<x≤50, (80-x)/30 @50<x<80, 0@x≥80
     * Tinggi  : Linear naik   → 0@x≤40, (x-40)/30 @40<x<70, 1@x≥70
     */
    public function fuzzifikasiKehadiran(float $x): array
    {
        $rendah = $this->linearTurun($x, 20, 60);
        $sedang = $this->segitiga($x, 20, 50, 80);
        $tinggi = $this->linearNaik($x, 40, 70);

        return [
            'Rendah' => $rendah,
            'Sedang' => $sedang,
            'Tinggi' => $tinggi,
        ];
    }

    /**
     * Fungsi keanggotaan Nilai Tugas
     * Domain: [0, 100]
     *
     * Rendah  : Linear turun  → 1@x≤30, (70-x)/40 @30<x<70, 0@x≥70
     * Sedang  : Segitiga      → 0@x≤30, (x-30)/25 @30<x≤55, (90-x)/35 @55<x<90, 0@x≥90
     * Tinggi  : Linear naik   → 0@x≤50, (x-50)/25 @50<x<75, 1@x≥75
     */
    public function fuzzifikasiNilaiTugas(float $x): array
    {
        $rendah = $this->linearTurun($x, 30, 70);
        $sedang = $this->segitiga($x, 30, 55, 90);
        $tinggi = $this->linearNaik($x, 50, 75);

        return [
            'Rendah' => $rendah,
            'Sedang' => $sedang,
            'Tinggi' => $tinggi,
        ];
    }

    /**
     * Fungsi keanggotaan Keaktifan Diskusi
     * Domain: [0, 100]
     *
     * Rendah  : Linear turun  → 1@x≤15, (55-x)/40 @15<x<55, 0@x≥55
     * Sedang  : Segitiga      → 0@x≤15, (x-15)/35 @15<x≤50, (85-x)/35 @50<x<85, 0@x≥85
     * Tinggi  : Linear naik   → 0@x≤50, (x-50)/25 @50<x<75, 1@x≥75
     */
    public function fuzzifikasiKeaktifanDiskusi(float $x): array
    {
        $rendah = $this->linearTurun($x, 15, 55);
        $sedang = $this->segitiga($x, 15, 50, 85);
        $tinggi = $this->linearNaik($x, 50, 75);

        return [
            'Rendah' => $rendah,
            'Sedang' => $sedang,
            'Tinggi' => $tinggi,
        ];
    }

    /**
     * Fungsi keanggotaan Output: Skor Evaluasi Kelulusan
     * Domain: [0, 100]
     *
     * Tidak Lulus : Linear turun  → 1@x≤20, (50-x)/30 @20<x<50, 0@x≥50
     * Perlu Perbaikan : Segitiga      → 0@x≤20, (x-20)/25 @20<x≤45, (80-x)/35 @45<x<80, 0@x≥80
     * Lulus       : Segitiga      → 0@x≤50, (x-50)/20 @50<x≤70, (100-x)/30 @70<x<100, 0@x≥100
     * Sangat Lulus: Linear naik   → 0@x≤70, (x-70)/20 @70<x<90, 1@x≥90
     */
    public function fungsiKeanggotaanOutput(): array
    {
        return [
            'Tidak Lulus' => ['type' => 'linear_turun', 'params' => [20, 50]],
            'Perlu Perbaikan' => ['type' => 'segitiga',     'params' => [20, 45, 80]],
            'Lulus'       => ['type' => 'segitiga',     'params' => [50, 70, 100]],
            'Sangat Lulus'=> ['type' => 'linear_naik',  'params' => [70, 90]],
        ];
    }

    /**
     * Hitung nilai keanggotaan output berdasarkan nilai x
     */
    public function hitungOutputMembership(string $himpunan, float $x): float
    {
        $output = $this->fungsiKeanggotaanOutput()[$himpunan];
        return match ($output['type']) {
            'linear_turun' => $this->linearTurun($x, $output['params'][0], $output['params'][1]),
            'segitiga'     => $this->segitiga($x, $output['params'][0], $output['params'][1], $output['params'][2]),
            'linear_naik'  => $this->linearNaik($x, $output['params'][0], $output['params'][1]),
            default        => 0.0,
        };
    }

    /**
     * Rule Base Mamdani - 27 rules (3^3 kombinasi)
     * Mapping: (Kehadiran, NilaiTugas, KeaktifanDiskusi) → Output
     */
    public function ruleBase(): array
    {
        return [
            // Semua Rendah → Tidak Lulus
            ['Rendah',  'Rendah',  'Rendah',  'Tidak Lulus'],
            // 2 Rendah + 1 Sedang → Tidak Lulus
            ['Rendah',  'Rendah',  'Sedang',  'Tidak Lulus'],
            ['Rendah',  'Sedang',  'Rendah',  'Tidak Lulus'],
            ['Sedang',  'Rendah',  'Rendah',  'Tidak Lulus'],
            // 1 Rendah + 2 Sedang → Perlu Perbaikan
            ['Rendah',  'Sedang',  'Sedang',  'Perlu Perbaikan'],
            ['Sedang',  'Rendah',  'Sedang',  'Perlu Perbaikan'],
            ['Sedang',  'Sedang',  'Rendah',  'Perlu Perbaikan'],
            // Semua Sedang → Perlu Perbaikan
            ['Sedang',  'Sedang',  'Sedang',  'Perlu Perbaikan'],
            // 2 Rendah + 1 Tinggi → Perlu Perbaikan
            ['Rendah',  'Rendah',  'Tinggi',  'Perlu Perbaikan'],
            ['Rendah',  'Tinggi',  'Rendah',  'Perlu Perbaikan'],
            ['Tinggi',  'Rendah',  'Rendah',  'Perlu Perbaikan'],
            // 1 Rendah + 1 Sedang + 1 Tinggi → Perlu Perbaikan
            ['Rendah',  'Sedang',  'Tinggi',  'Perlu Perbaikan'],
            ['Rendah',  'Tinggi',  'Sedang',  'Perlu Perbaikan'],
            ['Sedang',  'Rendah',  'Tinggi',  'Perlu Perbaikan'],
            ['Sedang',  'Tinggi',  'Rendah',  'Perlu Perbaikan'],
            ['Tinggi',  'Rendah',  'Sedang',  'Perlu Perbaikan'],
            ['Tinggi',  'Sedang',  'Rendah',  'Perlu Perbaikan'],
            // 2 Sedang + 1 Tinggi → Lulus
            ['Sedang',  'Sedang',  'Tinggi',  'Lulus'],
            ['Sedang',  'Tinggi',  'Sedang',  'Lulus'],
            ['Tinggi',  'Sedang',  'Sedang',  'Lulus'],
            // 1 Rendah + 2 Tinggi → Lulus
            ['Rendah',  'Tinggi',  'Tinggi',  'Lulus'],
            ['Tinggi',  'Rendah',  'Tinggi',  'Lulus'],
            ['Tinggi',  'Tinggi',  'Rendah',  'Lulus'],
            // 2 Tinggi + 1 Sedang → Lulus (duplikat dari atas, skip)
            // Semua Tinggi → Sangat Lulus
            ['Tinggi',  'Tinggi',  'Tinggi',  'Sangat Lulus'],
            // 1 Sedang + 2 Tinggi → Sangat Lulus
            ['Sedang',  'Tinggi',  'Tinggi',  'Sangat Lulus'],
            ['Tinggi',  'Sedang',  'Tinggi',  'Sangat Lulus'],
            ['Tinggi',  'Tinggi',  'Sedang',  'Sangat Lulus'],
        ];
    }

    /**
     * Proses fuzzy inference Mamdani lengkap
     *
     * @param float $kehadiran        Persentase kehadiran (0-100)
     * @param float $nilaiTugas       Nilai tugas (0-100)
     * @param float $keaktifanDiskusi Skor keaktifan diskusi (0-100)
     * @return array Hasil fuzzifikasi, firing strength per rule, output
     */
    public function hitung(float $kehadiran, float $nilaiTugas, float $keaktifanDiskusi): array
    {
        $kehadiran    = max(0, min(100, $kehadiran));
        $nilaiTugas   = max(0, min(100, $nilaiTugas));
        $keaktifanDiskusi = max(0, min(100, $keaktifanDiskusi));

        $fuzzKehadiran    = $this->fuzzifikasiKehadiran($kehadiran);
        $fuzzNilaiTugas   = $this->fuzzifikasiNilaiTugas($nilaiTugas);
        $fuzzKeaktifan    = $this->fuzzifikasiKeaktifanDiskusi($keaktifanDiskusi);

        $rules = $this->ruleBase();
        $firingStrengths = [];

        foreach ($rules as $rule) {
            [$k, $t, $d, $output] = $rule;
            $strength = min(
                $fuzzKehadiran[$k],
                $fuzzNilaiTugas[$t],
                $fuzzKeaktifan[$d]
            );
            $firingStrengths[] = [
                'rule'     => "IF Kehadiran=$k AND NilaiTugas=$t AND Keaktifan=$d THEN $output",
                'kehadiran_membership' => $fuzzKehadiran[$k],
                'tugas_membership'     => $fuzzNilaiTugas[$t],
                'diskusi_membership'   => $fuzzKeaktifan[$d],
                'output'   => $output,
                'strength' => $strength,
            ];
        }

        $aggregatedOutput = $this->agregasi($firingStrengths);
        $defuzzified      = $this->defuzzifikasi($aggregatedOutput);
        $kategori         = $this->tentukanKategori($defuzzified);

        return [
            'input' => [
                'kehadiran'        => $kehadiran,
                'nilai_tugas'      => $nilaiTugas,
                'keaktifan_diskusi'=> $keaktifanDiskusi,
            ],
            'fuzzifikasi' => [
                'kehadiran'   => $fuzzKehadiran,
                'nilai_tugas' => $fuzzNilaiTugas,
                'keaktifan_diskusi' => $fuzzKeaktifan,
            ],
            'rules'             => $firingStrengths,
            'aggregated_output' => $aggregatedOutput,
            'hasil_fuzzy'       => round($defuzzified, 2),
            'kategori'          => $kategori,
        ];
    }

    /**
     * Agregasi output: menggabungkan semua rule yang aktif
     * menggunakan metode MAX untuk setiap himpunan output
     */
    private function agregasi(array $firingStrengths): array
    {
        $aggregated = [];
        foreach ($this->outputSets as $himpunan) {
            $maxStrength = 0;
            foreach ($firingStrengths as $fs) {
                if ($fs['output'] === $himpunan && $fs['strength'] > $maxStrength) {
                    $maxStrength = $fs['strength'];
                }
            }
            $aggregated[$himpunan] = $maxStrength;
        }
        return $aggregated;
    }

    /**
     * Defuzzifikasi menggunakan metode Centroid (Center of Gravity)
     *
     * Rumus: COG = Σ(μ(yi) × yi) / Σ(μ(yi))
     * di mana yi adalah titik tengah dari setiap himpunan output
     * dan μ(yi) adalah nilai keanggotaan (firing strength)
     */
    private function defuzzifikasi(array $aggregated): float
    {
        $titikTengah = [
            'Tidak Lulus' => 25,
            'Perlu Perbaikan' => 50,
            'Lulus'       => 75,
            'Sangat Lulus'=> 95,
        ];

        $numerator   = 0;
        $denominator = 0;

        foreach ($aggregated as $himpunan => $strength) {
            if ($strength > 0) {
                $numerator   += $strength * $titikTengah[$himpunan];
                $denominator += $strength;
            }
        }

        if ($denominator === 0) {
            return 0;
        }

        return $numerator / $denominator;
    }

    /**
     * Tentukan kategori berdasarkan nilai defuzzifikasi
     */
    private function tentukanKategori(float $nilai): string
    {
        return match (true) {
            $nilai < 35  => 'Tidak Lulus',
            $nilai < 55  => 'Perlu Perbaikan',
            $nilai < 80  => 'Lulus',
            default      => 'Sangat Lulus',
        };
    }

    // ==================== Fungsi Keanggotaan Dasar ====================

    /**
     * Linear Turun (Trapesium/Kiri)
     *
     *     1 ___________
     *      |           \
     *      |            \
     *      |             \
     *   0  |______________\____
     *          a    b
     *
     * μ(x) = 1,             x ≤ a
     * μ(x) = (b - x)/(b-a), a < x < b
     * μ(x) = 0,             x ≥ b
     */
    private function linearTurun(float $x, float $a, float $b): float
    {
        if ($x <= $a) return 1.0;
        if ($x >= $b) return 0.0;
        return ($b - $x) / ($b - $a);
    }

    /**
     * Segitiga (Triangular)
     *
     *           /\
     *          /  \
     *         /    \
     *        /      \
     *   0___/________\___0
     *       a   b    c
     *
     * μ(x) = 0,               x ≤ a
     * μ(x) = (x - a)/(b - a), a < x ≤ b
     * μ(x) = (c - x)/(c - b), b < x < c
     * μ(x) = 0,               x ≥ c
     */
    private function segitiga(float $x, float $a, float $b, float $c): float
    {
        if ($x <= $a || $x >= $c) return 0.0;
        if ($x <= $b) return ($x - $a) / ($b - $a);
        return ($c - $x) / ($c - $b);
    }

    /**
     * Linear Naik (Trapesium/Kanan)
     *
     *              ___________ 1
     *             /
     *            /
     *           /
     * _________/              0
     *     a    b
     *
     * μ(x) = 0,             x ≤ a
     * μ(x) = (x - a)/(b-a), a < x < b
     * μ(x) = 1,             x ≥ b
     */
    private function linearNaik(float $x, float $a, float $b): float
    {
        if ($x <= $a) return 0.0;
        if ($x >= $b) return 1.0;
        return ($x - $a) / ($b - $a);
    }
}
