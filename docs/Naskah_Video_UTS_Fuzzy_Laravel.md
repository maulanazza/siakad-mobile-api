# NASKAH VIDEO UTS - Logika Fuzzy Mamdani dalam Sistem Informasi Akademik (Laravel)

## Studi Kasus: NIM Genap — Manajemen Belajar
**Prediksi Kelulusan Mata Kuliah Berdasarkan Kehadiran, Nilai Tugas, dan Keaktifan Diskusi**

---

## DAFTAR ISI
1. [Pendahuluan & Identitas](#1-pendahuluan)
2. [Variabel Input & Output Fuzzy](#2-variabel-fuzzy)
3. [Aturan Fuzzy / Rule Base](#3-rule-base)
4. [Perhitungan Manual (Inferensi & Defuzzifikasi)](#4-perhitungan-manual)
5. [Implementasi di Laravel](#5-implementasi-laravel)
6. [Analisis & Kesimpulan](#6-analisis-kesimpulan)

---

# 1. PENDAHULUAN

## Script Narasi Video (0:00 - 1:30)

> "Assalamualaikum warahmatullahi wabarakatuh. Perkenalkan, saya [Nama], NIM [NIM Genap], dari program studi [Prodi]. Pada kesempatan ini, saya akan mempresentasikan tugas UTS mata kuliah [Nama Mata Kuliah], yaitu mengenai implementasi **Logika Fuzzy Mamdani** pada aplikasi **Sistem Informasi Akademik** berbasis **Laravel**.
>
> Studi kasus yang saya ambil adalah **Manajemen Belajar** (NIM Genap), yaitu sistem prediksi kelulusan mata kuliah berdasarkan tiga variabel input: kehadiran, nilai tugas, dan keaktifan diskusi. Sistem ini menggunakan metode **Mamdani** dengan defuzzifikasi **Centroid (Center of Gravity)**.
>
> Berikut adalah identitas saya dan project yang saya kerjakan."

## Yang Ditampilkan di Video:
- **Slide/Overlay**: Nama lengkap, NIM, Prodi, Mata Kuliah
- **Tampilan**: Buka browser, tampilkan halaman login aplikasi Laravel
- **Aplikasi**: Login ke sistem dengan akun admin

---

# 2. VARIABEL INPUT & OUTPUT FUZZY

## Script Narasi Video (1:30 - 5:00)

> "Sistem fuzzy yang saya bangun memiliki **3 variabel input** dan **1 variabel output**. Mari kita bahas satu per satu."

### 2.1 Variabel Input 1: Kehadiran (0-100%)

> "**Variabel pertama adalah Kehadiran**, dengan domain 0 hingga 100 (persentase). Kehadiran ini merepresentasikan seberapa sering mahasiswa hadir di kelas selama perkuliahan.
>
> Himpunan fuzzy untuk kehadiran terdiri dari 3 himpunan:
> - **Rendah**: Menggunakan fungsi keanggotaan **linear turun (trapesium kiri)**, dengan rumus: μ(x) = 1 jika x ≤ 20, μ(x) = (60 - x) / 40 jika 20 < x < 60, μ(x) = 0 jika x ≥ 60
> - **Sedang**: Menggunakan fungsi keanggotaan **segitiga**, dengan rumus: μ(x) = 0 jika x ≤ 20, μ(x) = (x - 20) / 30 jika 20 < x ≤ 50, μ(x) = (80 - x) / 30 jika 50 < x < 80, μ(x) = 0 jika x ≥ 80
> - **Tinggi**: Menggunakan fungsi keanggotaan **linear naik (trapesium kanan)**, dengan rumus: μ(x) = 0 jika x ≤ 40, μ(x) = (x - 40) / 30 jika 40 < x < 70, μ(x) = 1 jika x ≥ 70"

### 2.2 Variabel Input 2: Nilai Tugas (0-100)

> "**Variabel kedua adalah Nilai Tugas**, dengan domain 0 hingga 100. Nilai tugas ini merepresentasikan rata-rata nilai tugas yang telah dikerjakan mahasiswa.
>
> Himpunan fuzzy untuk nilai tugas:
> - **Rendah**: Linear turun → μ(x) = 1 jika x ≤ 30, μ(x) = (70 - x) / 40 jika 30 < x < 70, μ(x) = 0 jika x ≥ 70
> - **Sedang**: Segitiga → μ(x) = 0 jika x ≤ 30, μ(x) = (x - 30) / 25 jika 30 < x ≤ 55, μ(x) = (90 - x) / 35 jika 55 < x < 90, μ(x) = 0 jika x ≥ 90
> - **Tinggi**: Linear naik → μ(x) = 0 jika x ≤ 50, μ(x) = (x - 50) / 25 jika 50 < x < 75, μ(x) = 1 jika x ≥ 75"

### 2.3 Variabel Input 3: Keaktifan Diskusi (0-100)

> "**Variabel ketiga adalah Keaktifan Diskusi**, dengan domain 0 hingga 100. Variabel ini mengukur seberapa aktif mahasiswa berpartisipasi dalam diskusi kelas.
>
> Himpunan fuzzy untuk keaktifan diskusi:
> - **Rendah**: Linear turun → μ(x) = 1 jika x ≤ 15, μ(x) = (55 - x) / 40 jika 15 < x < 55, μ(x) = 0 jika x ≥ 55
> - **Sedang**: Segitiga → μ(x) = 0 jika x ≤ 15, μ(x) = (x - 15) / 35 jika 15 < x ≤ 50, μ(x) = (85 - x) / 35 jika 50 < x < 85, μ(x) = 0 jika x ≥ 85
> - **Tinggi**: Linear naik → μ(x) = 0 jika x ≤ 50, μ(x) = (x - 50) / 25 jika 50 < x < 75, μ(x) = 1 jika x ≥ 75"

### 2.4 Variabel Output: Skor Evaluasi Kelulusan (0-100)

> "**Variabel output** dari sistem ini adalah **Skor Evaluasi Kelulusan**, dengan domain 0 hingga 100. Skor ini menentukan apakah mahasiswa dinyatakan lulus atau tidak berdasarkan kombinasi tiga input di atas.
>
> Himpunan fuzzy output terdiri dari 4 himpunan:
> - **Tidak Lulus** (titik tengah: 25): Linear turun → μ = 1 jika x ≤ 20, μ = (50-x)/30 jika 20 < x < 50, μ = 0 jika x ≥ 50
> - **Perlu Perbaikan** (titik tengah: 50): Segitiga → μ = 0 jika x ≤ 20, μ = (x-20)/25 jika 20 < x ≤ 45, μ = (80-x)/35 jika 45 < x < 80, μ = 0 jika x ≥ 80
> - **Lulus** (titik tengah: 75): Segitiga → μ = 0 jika x ≤ 50, μ = (x-50)/20 jika 50 < x ≤ 70, μ = (100-x)/30 jika 70 < x < 100, μ = 0 jika x ≥ 100
> - **Sangat Lulus** (titik tengah: 95): Linear naik → μ = 0 jika x ≤ 70, μ = (x-70)/20 jika 70 < x < 90, μ = 1 jika x ≥ 90"

## Yang Ditampilkan di Video:
- **Tampilan Laravel**: Buka halaman `/fuzzy/create`, tunjukkan form input
- **Tabel Ringkasan**: Tampilkan tabel berikut di layar:

| No | Variabel | Tipe | Domain | Himpunan Fuzzy | Fungsi Keanggotaan |
|----|----------|------|--------|----------------|---------------------|
| 1 | Kehadiran | Input | [0, 100] | Rendah, Sedang, Tinggi | Linear Turun, Segitiga, Linear Naik |
| 2 | Nilai Tugas | Input | [0, 100] | Rendah, Sedang, Tinggi | Linear Turun, Segitiga, Linear Naik |
| 3 | Keaktifan Diskusi | Input | [0, 100] | Rendah, Sedang, Tinggi | Linear Turun, Segitiga, Linear Naik |
| 4 | Skor Kelulusan | Output | [0, 100] | Tidak Lulus, Perlu Perbaikan, Lulus, Sangat Lulus | Linear Turun, Segitiga, Segitiga, Linear Naik |

- **Grafik**: Tampilkan grafik fungsi keanggotaan (bisa menggunakan gambar/grafik dari referensi)

---

# 3. ATURAN FUZZY / RULE BASE

## Script Narasi Video (5:00 - 8:00)

> "Selanjutnya adalah **Rule Base** atau basis aturan fuzzy. Karena kita memiliki 3 variabel input, masing-masing dengan 3 himpunan fuzzy, maka total kombinasi adalah 3 × 3 × 3 = **27 aturan**. Berikut adalah tabel rule base lengkap:"

### Tabel Rule Base (27 Aturan)

| No | Kehadiran | Nilai Tugas | Keaktifan Diskusi | Output |
|----|-----------|-------------|-------------------|--------|
| 1 | Rendah | Rendah | Rendah | Tidak Lulus |
| 2 | Rendah | Rendah | Sedang | Tidak Lulus |
| 3 | Rendah | Sedang | Rendah | Tidak Lulus |
| 4 | Sedang | Rendah | Rendah | Tidak Lulus |
| 5 | Rendah | Sedang | Sedang | Perlu Perbaikan |
| 6 | Sedang | Rendah | Sedang | Perlu Perbaikan |
| 7 | Sedang | Sedang | Rendah | Perlu Perbaikan |
| 8 | Sedang | Sedang | Sedang | Perlu Perbaikan |
| 9 | Rendah | Rendah | Tinggi | Perlu Perbaikan |
| 10 | Rendah | Tinggi | Rendah | Perlu Perbaikan |
| 11 | Tinggi | Rendah | Rendah | Perlu Perbaikan |
| 12 | Rendah | Sedang | Tinggi | Perlu Perbaikan |
| 13 | Rendah | Tinggi | Sedang | Perlu Perbaikan |
| 14 | Sedang | Rendah | Tinggi | Perlu Perbaikan |
| 15 | Sedang | Tinggi | Rendah | Perlu Perbaikan |
| 16 | Tinggi | Rendah | Sedang | Perlu Perbaikan |
| 17 | Tinggi | Sedang | Rendah | Perlu Perbaikan |
| 18 | Sedang | Sedang | Tinggi | Lulus |
| 19 | Sedang | Tinggi | Sedang | Lulus |
| 20 | Tinggi | Sedang | Sedang | Lulus |
| 21 | Rendah | Tinggi | Tinggi | Lulus |
| 22 | Tinggi | Rendah | Tinggi | Lulus |
| 23 | Tinggi | Tinggi | Rendah | Lulus |
| 24 | Tinggi | Tinggi | Tinggi | Sangat Lulus |
| 25 | Sedang | Tinggi | Tinggi | Sangat Lulus |
| 26 | Tinggi | Sedang | Tinggi | Sangat Lulus |
| 27 | Tinggi | Tinggi | Sedang | Sangat Lulus |

> "Aturan ini disusun berdasarkan logika:
> - Jika **semua input rendah**, maka output = **Tidak Lulus**
> - Jika **2 input rendah + 1 sedang/tinggi**, maka output = **Tidak Lulus** atau **Perlu Perbaikan**
> - Jika **semua input sedang**, maka output = **Perlu Perbaikan**
> - Jika **kombinasi sedang dan tinggi**, maka output = **Lulus**
> - Jika **semua input tinggi**, maka output = **Sangat Lulus**
>
> Metode yang digunakan adalah **Mamdani**, di mana firing strength setiap aturan dihitung menggunakan operator **MIN** (fuzzifikasi), dan agregasi menggunakan operator **MAX**."

## Yang Ditampilkan di Video:
- **Tabel Rule Base**: Tampilkan tabel 27 aturan di layar
- **Kode PHP**: Buka file `app/Services/FuzzyService.php`, tunjukkan fungsi `ruleBase()`
- **Penjelasan**: Jelaskan logika di balik mapping aturan

---

# 4. PERHITUNGAN MANUAL (INFERENSI & DEFUZZIFIKASI)

## Script Narasi Video (8:00 - 15:00)

> "Sekarang kita akan melakukan **perhitungan manual** menggunakan data mahasiswa nyata dari sistem. Ambil contoh mahasiswa dengan data berikut:
>
> **Data Mahasiswa:**
> - Nama: Ahmad Rizki
> - NIM: 2024002
> - Kehadiran: 75%
> - Nilai Tugas: 80
> - Keaktifan Diskusi: 65
>
> Mari kita hitung langkah demi langkah."

### 4.1 Langkah 1: Fuzzifikasi

> "**Langkah pertama adalah fuzzifikasi**, yaitu mengubah nilai input crisp menjadi nilai keanggotaan fuzzy."

#### Fuzzifikasi Kehadiran (x = 75)

> "Untuk Kehadiran = 75:
> - **μ_Rendah(75)**: Karena 75 ≥ 60, maka μ = 0
> - **μ_Sedang(75)**: Karena 75 < 80, maka μ = (80 - 75) / 30 = 5/30 = **0.1667**
> - **μ_Tinggi(75)**: Karena 75 ≥ 70, maka μ = **1.0000**
>
> Jadi: Kehadiran → {Rendah: 0, Sedang: 0.1667, Tinggi: 1.0000}"

#### Fuzzifikasi Nilai Tugas (x = 80)

> "Untuk Nilai Tugas = 80:
> - **μ_Rendah(80)**: Karena 80 ≥ 70, maka μ = 0
> - **μ_Sedang(80)**: Karena 80 < 90, maka μ = (90 - 80) / 35 = 10/35 = **0.2857**
> - **μ_Tinggi(80)**: Karena 80 ≥ 75, maka μ = **1.0000**
>
> Jadi: Nilai Tugas → {Rendah: 0, Sedang: 0.2857, Tinggi: 1.0000}"

#### Fuzzifikasi Keaktifan Diskusi (x = 65)

> "Untuk Keaktifan Diskusi = 65:
> - **μ_Rendah(65)**: Karena 65 ≥ 55, maka μ = 0
> - **μ_Sedang(65)**: Karena 65 < 85, maka μ = (85 - 65) / 35 = 20/35 = **0.5714**
> - **μ_Tinggi(65)**: Karena 65 < 75, maka μ = (65 - 50) / 25 = 15/25 = **0.6000**
>
> Jadi: Keaktifan → {Rendah: 0, Sedang: 0.5714, Tinggi: 0.6000}"

### 4.2 Langkah 2: Evaluasi Rule (Inferensi)

> "**Langkah kedua adalah evaluasi rule**, di mana kita menghitung firing strength setiap aturan yang aktif menggunakan operator MIN."

#### Tabel Evaluasi Rule (hanya rule yang aktif/strength > 0)

| No | Rule (IF-THEN) | μ(Kehadiran) | μ(Tugas) | μ(Diskusi) | Min (α-cut) | Output |
|----|----------------|--------------|----------|------------|-------------|--------|
| 18 | IF Sedang AND Sedang AND Tinggi THEN Lulus | 0.1667 | 0.2857 | 0.6000 | **0.1667** | Lulus |
| 19 | IF Sedang AND Tinggi AND Sedang THEN Lulus | 0.1667 | 1.0000 | 0.5714 | **0.1667** | Lulus |
| 20 | IF Tinggi AND Sedang AND Sedang THEN Lulus | 1.0000 | 0.2857 | 0.5714 | **0.2857** | Lulus |
| 25 | IF Sedang AND Tinggi AND Tinggi THEN Sangat Lulus | 0.1667 | 1.0000 | 0.6000 | **0.1667** | Sangat Lulus |
| 26 | IF Tinggi AND Sedang AND Tinggi THEN Sangat Lulus | 1.0000 | 0.2857 | 0.6000 | **0.2857** | Sangat Lulus |
| 27 | IF Tinggi AND Tinggi AND Sedang THEN Sangat Lulus | 1.0000 | 1.0000 | 0.5714 | **0.5714** | Sangat Lulus |

> "Rule lainnya memiliki firing strength = 0 karena salah satu input-nya adalah Rendah (μ = 0), sehingga MIN dari komponen tersebut juga 0.
>
> Contoh perhitungan Rule 18:
> MIN(μ_Sedang_Kehadiran, μ_Sedang_Tugas, μ_Tinggi_Diskusi)
> = MIN(0.1667, 0.2857, 0.6000)
> = **0.1667** (nilai terkecil)"

### 4.3 Langkah 3: Agregasi

> "**Langkah ketiga adalah agregasi**, di mana kita menggabungkan semua rule yang menghasilkan output yang sama menggunakan operator **MAX**."

#### Tabel Agregasi

| Himpunan Output | Rule yang Aktif | Max μ (Agregasi) |
|-----------------|-----------------|-------------------|
| Tidak Lulus | - | 0 |
| Perlu Perbaikan | - | 0 |
| Lulus | Rule 18 (0.1667), Rule 19 (0.1667), Rule 20 (0.2857) | **0.2857** |
| Sangat Lulus | Rule 25 (0.1667), Rule 26 (0.2857), Rule 27 (0.5714) | **0.5714** |

> "Jadi hasil agregasi:
> - μ(Tidak Lulus) = 0
> - μ(Perlu Perbaikan) = 0
> - μ(Lulus) = MAX(0.1667, 0.1667, 0.2857) = **0.2857**
> - μ(Sangat Lulus) = MAX(0.1667, 0.2857, 0.5714) = **0.5714**"

### 4.4 Langkah 4: Defuzzifikasi (Centroid/COG)

> "**Langkah keempat adalah defuzzifikasi** menggunakan metode **Centroid (Center of Gravity)**.
>
> Rumus COG:
> COG = Σ(μ(yi) × yi) / Σ(μ(yi))
>
> Di mana yi adalah titik tengah dari setiap himpunan output:
> - Tidak Lulus: 25
> - Perlu Perbaikan: 50
> - Lulus: 75
> - Sangat Lulus: 95"

#### Perhitungan COG

| Himpunan Output | μ (Agregasi) | Titik Tengah (yi) | μ × yi |
|-----------------|--------------|-------------------|---------|
| Tidak Lulus | 0 | 25 | 0 |
| Perlu Perbaikan | 0 | 50 | 0 |
| Lulus | 0.2857 | 75 | 21.4275 |
| Sangat Lulus | 0.5714 | 95 | 54.2830 |
| **TOTAL** | **0.8571** | | **75.7105** |

> "COG = 75.7105 / 0.8571 = **88.33** (dibulatkan)
>
> Jadi **Skor Evaluasi Kelulusan** untuk mahasiswa Ahmad Rizki adalah **88.33**, yang termasuk dalam kategori **Sangat Lulus** (≥ 80).
>
> Artinya, berdasarkan kombinasi kehadiran 75%, nilai tugas 80, dan keaktifan diskusi 65, mahasiswa ini diprediksi **sangat layak lulus** mata kuliah."

## Yang Ditampilkan di Video:
- **Slide Perhitungan**: Tampilkan setiap langkah perhitungan di layar
- **Aplikasi Laravel**: Buka `/fuzzy/create`, masukkan data:
  - Pilih mahasiswa (atau buat data baru)
  - Kehadiran: 75
  - Nilai Tugas: 80
  - Keaktifan Diskusi: 65
- **Klik "Hitung Fuzzy"**: Tampilkan hasil detail di halaman `/fuzzy/{id}`
- **Bandingkan**: Tunjukkan bahwa hasil aplikasi = hasil perhitungan manual

---

# 5. IMPLEMENTASI DI LARAVEL

## Script Narasi Video (15:00 - 22:00)

> "Sekarang kita masuk ke bagian **implementasi di Laravel**. Saya akan menjelaskan struktur model, migration, controller, service, dan view yang digunakan."

### 5.1 Struktur Project

> "Berikut adalah struktur file yang terlibat dalam modul fuzzy:"

```
app/
├── Models/
│   ├── Mahasiswa.php          (Model utama mahasiswa)
│   └── FuzzyResult.php        (Model hasil perhitungan fuzzy)
├── Services/
│   └── FuzzyService.php       (Logika fuzzy Mamdani)
├── Http/Controllers/
│   └── FuzzyController.php    (Controller modul fuzzy)
resources/views/
│   └── fuzzy/
│       ├── index.blade.php    (Dashboard + grafik + tabel)
│       ├── create.blade.php   (Form input fuzzy)
│       └── show.blade.php     (Detail perhitungan fuzzy)
database/migrations/
│   └── ..._create_fuzzy_results_table.php
routes/
│   └── web.php                (Route fuzzy)
```

### 5.2 ERD (Entity Relationship Diagram)

> "Berikut adalah ERD untuk tabel fuzzy_results:"

```mermaid
erDiagram
    MAHASISWA ||--o{ FUZZY_RESULTS : "memiliki"
    
    FUZZY_RESULTS {
        bigint id PK
        bigint mahasiswa_id FK
        float kehadiran
        float nilai_tugas
        float keaktifan_diskusi
        double hasil_fuzzy
        string kategori
        timestamp created_at
        timestamp updated_at
    }
    
    MAHASISWA {
        bigint id PK
        string nim UK
        string nama
        string prodi
        string fakultas
        bigint user_id FK
    }
```

> "Tabel `fuzzy_results` memiliki relasi **one-to-many** dengan tabel `mahasiswa`. Setiap baris di tabel `fuzzy_results` menyimpan:
> - **mahasiswa_id**: FK ke tabel mahasiswa
> - **kehadiran, nilai_tugas, keaktifan_diskusi**: 3 variabel input fuzzy
> - **hasil_fuzzy**: output defuzzifikasi (skor 0-100)
> - **kategori**: hasil klasifikasi (Tidak Lulus / Perlu Perbaikan / Lulus / Sangat Lulus)"

### 5.3 Migration

> "Berikut adalah kode migration untuk membuat tabel fuzzy_results:"

```php
// database/migrations/2026_07_25_121130_alter_fuzzy_results_table_for_manajemen_belajar.php

Schema::create('fuzzy_results', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('mahasiswa_id');
    $table->float('kehadiran')->comment('Persentase kehadiran 0-100');
    $table->float('nilai_tugas')->comment('Nilai tugas 0-100');
    $table->float('keaktifan_diskusi')->comment('Skor keaktifan diskusi 0-100');
    $table->double('hasil_fuzzy')->comment('Output defuzzifikasi 0-100');
    $table->string('kategori')->comment('Tidak Lulus / Perlu Perbaikan / Lulus / Sangat Lulus');
    $table->timestamps();

    $table->foreign('mahasiswa_id')
          ->references('id')
          ->on('mahasiswa')
          ->onDelete('cascade');
});
```

> "Perhatikan bahwa tabel ini memiliki **foreign key** ke tabel `mahasiswa` dengan **ON DELETE CASCADE**, sehingga jika data mahasiswa dihapus, data fuzzy-nya juga otomatis terhapus."

### 5.4 Model FuzzyResult

> "Berikut adalah model Eloquent untuk FuzzyResult:"

```php
// app/Models/FuzzyResult.php

class FuzzyResult extends Model
{
    protected $table = 'fuzzy_results';

    protected $fillable = [
        'mahasiswa_id', 'kehadiran', 'nilai_tugas',
        'keaktifan_diskusi', 'hasil_fuzzy', 'kategori',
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
```

### 5.5 FuzzyService (Logika Fuzzy Mamdani)

> "Ini adalah **jantung dari sistem fuzzy** kita. FuzzyService berisi seluruh logika perhitungan fuzzy Mamdani, mulai dari fuzzifikasi, rule base, inferensi, hingga defuzzifikasi."

```php
// app/Services/FuzzyService.php (Ringkasan Struktur)

class FuzzyService
{
    // 1. Fungsi Keanggotaan Dasar
    private function linearTurun(float $x, float $a, float $b): float
    private function segitiga(float $x, float $a, float $b, float $c): float
    private function linearNaik(float $x, float $a, float $b): float

    // 2. Fuzzifikasi untuk setiap input
    public function fuzzifikasiKehadiran(float $x): array
    public function fuzzifikasiNilaiTugas(float $x): array
    public function fuzzifikasiKeaktifanDiskusi(float $x): array

    // 3. Rule Base (27 aturan)
    public function ruleBase(): array

    // 4. Proses Utama: Inferensi + Defuzzifikasi
    public function hitung(float $kehadiran, float $nilaiTugas, float $keaktifanDiskusi): array

    // 5. Agregasi (MAX per himpunan output)
    private function agregasi(array $firingStrengths): array

    // 6. Defuzzifikasi (Centroid/COG)
    private function defuzzifikasi(array $aggregated): float
}
```

> "Alur eksekusi fungsi `hitung()`:
> 1. Clamping input ke range [0, 100]
> 2. Fuzzifikasi ketiga input
> 3. Evaluasi 27 aturan (firing strength = MIN)
> 4. Agregasi output (MAX per himpunan)
> 5. Defuzzifikasi dengan Centroid
> 6. Kategorisasi hasil"

### 5.6 FuzzyController

> "Controller mengelola alur HTTP dari input hingga output:"

```php
// app/Http/controllers/FuzzyController.php (Alur)

class FuzzyController extends Controller
{
    // GET /fuzzy → Dashboard dengan grafik dan tabel
    public function index()

    // GET /fuzzy/create → Form input
    public function create()

    // POST /fuzzy → Proses fuzzy dan simpan
    public function store(Request $request)
    {
        // 1. Validasi input
        // 2. Panggil FuzzyService->hitung()
        // 3. Simpan ke tabel fuzzy_results
        // 4. Redirect ke halaman detail
    }

    // GET /fuzzy/{id} → Detail perhitungan
    public function showDetail($id)
    {
        // Ambil data dari DB, hitung ulang fuzzy,
        // tampilkan detail fuzzifikasi, rules, defuzzifikasi
    }

    // DELETE /fuzzy/{id} → Hapus data
    public function destroy($id)
}
```

### 5.7 Routes

> "Berikut adalah route yang digunakan:"

```php
// routes/web.php
Route::get('/fuzzy', [FuzzyController::class, 'index'])->name('fuzzy.index');
Route::get('/fuzzy/create', [FuzzyController::class, 'create'])->name('fuzzy.create');
Route::post('/fuzzy', [FuzzyController::class, 'store'])->name('fuzzy.store');
Route::get('/fuzzy/{id}', [FuzzyController::class, 'showDetail'])->name('fuzzy.show-detail');
Route::delete('/fuzzy/{id}', [FuzzyController::class, 'destroy'])->name('fuzzy.destroy');
```

### 5.8 Flowchart Alur Program

> "Berikut adalah flowchart alur program dari input hingga output fuzzy:"

```
┌─────────────────────────────┐
│  User membuka /fuzzy/create │
└──────────────┬──────────────┘
               ▼
┌─────────────────────────────┐
│  Pilih mahasiswa + input    │
│  kehadiran, tugas, diskusi  │
└──────────────┬──────────────┘
               ▼
┌─────────────────────────────┐
│  Submit form (POST /fuzzy)  │
└──────────────┬──────────────┘
               ▼
┌─────────────────────────────┐
│  Validasi input (Controller)│
│  - mahasiswa_id exists      │
│  - 3 input numeric 0-100    │
└──────────────┬──────────────┘
               ▼
┌─────────────────────────────┐
│  Panggil FuzzyService       │
│  → hitung(kehadiran, tugas, │
│    diskusi)                 │
└──────────────┬──────────────┘
               ▼
┌─────────────────────────────┐
│  FUZZIFIKASI                │
│  - μ Kehadiran (R/S/T)     │
│  - μ Nilai Tugas (R/S/T)   │
│  - μ Keaktifan (R/S/T)     │
└──────────────┬──────────────┘
               ▼
┌─────────────────────────────┐
│  EVALUASI RULE (27 rules)   │
│  - Firing strength = MIN    │
│  - 3 input → 1 output      │
└──────────────┬──────────────┘
               ▼
┌─────────────────────────────┐
│  AGREGASI (MAX per output)  │
│  - Gabungkan rule aktif     │
└──────────────┬──────────────┘
               ▼
┌─────────────────────────────┐
│  DEFUZZIFIKASI (Centroid)   │
│  COG = Σ(μ×y) / Σ(μ)       │
│  → Skor crisp 0-100        │
└──────────────┬──────────────┘
               ▼
┌─────────────────────────────┐
│  KATEGORISASI               │
│  <35: Tidak Lulus           │
│  35-55: Perlu Perbaikan     │
│  55-80: Lulus               │
│  ≥80: Sangat Lulus          │
└──────────────┬──────────────┘
               ▼
┌─────────────────────────────┐
│  Simpan ke fuzzy_results    │
│  → Redirect ke /fuzzy/{id}  │
│  → Tampilkan detail hasil   │
└─────────────────────────────┘
```

## Yang Ditampilkan di Video:
- **Terminal/Code Editor**: Buka project di VS Code, tunjukkan struktur folder
- **File Migration**: Buka dan jelaskan file migration
- **File Model**: Buka `FuzzyResult.php`
- **File Service**: Buka `FuzzyService.php`, jelaskan fungsi utama
- **File Controller**: Buka `FuzzyController.php`, jelaskan alur
- **File Routes**: Buka `routes/web.php`, tunjukkan route fuzzy
- **File Views**: Buka `fuzzy/create.blade.php`, `fuzzy/show.blade.php`

---

# 6. ANALISIS & KESIMPULAN

## Script Narasi Video (22:00 - 25:00)

### 6.1 Mengapa Metode Mamdani?

> "**Mengapa saya memilih metode Mamdani** dan bukan Tsukamoto?
>
> 1. **Interpretasi yang mudah dipahami**: Mamdani menggunakan fungsi keanggotaan fuzzy untuk input DAN output, sehingga hasilnya bisa diinterpretasikan dalam bahasa manusia (seperti 'Lulus', 'Sangat Lulus').
>
> 2. **Rule base yang intuitif**: Aturan IF-THEN dalam Mamdani mirip dengan cara manusia berpikir, misalnya 'JIKA kehadiran tinggi DAN nilai tugas tinggi MAKA lulus'.
>
> 3. **Transparansi proses**: Setiap langkah (fuzzifikasi, inferensi, agregasi, defuzzifikasi) bisa ditampilkan dan diverifikasi secara manual, cocok untuk demonstrasi akademik.
>
> 4. **Cocok untuk sistem prediksi**: Dalam konteks manajemen belajar, output fuzzy (bukan crisp langsung) memberikan fleksibilitas dalam menentukan kategori kelulusan.
>
> Metode Tsukamoto lebih cocok untuk kasus di mana output sudah berupa nilai crisp (numerik), dan setiap rule memiliki fungsi keanggotaan output monoton. Untuk kasus manajemen belajar ini, Mamdani lebih sesuai."

### 6.2 Keunggulan Fuzzy dibandingkan If-Else Biasa

> "**Manfaat penerapan logika fuzzy dibandingkan sistem penilaian konvensional (if-else biasa):**
>
> 1. **Mengatasi ambiguitas**: Dalam sistem if-else, batas antara 'lulus' dan 'tidak lulus' bersifat krisis (misal: nilai 74 = tidak lulus, nilai 75 = lulus). Fuzzy memberikan transisi yang **gradual dan realistis**.
>
> 2. **Menangani ketidakpastian**: Data kehadiran, nilai tugas, dan keaktifan diskusi memiliki **ketidakpastian dan variasi**. Fuzzy mampu memproses nilai yang tidak pasti ini dengan lebih baik.
>
> 3. **Multi-input weighted**: Sistem if-else sederhana sulit mengkombinasikan banyak input secara seimbang. Fuzzy secara natural mengkombinasikan 3 input dengan **bobot yang fleksibel** melalui rule base.
>
> 4. **Output yang lebih granular**: Alih-alih hanya menghasilkan label 'Lulus'/'Tidak Lulus', fuzzy menghasilkan **skor numerik** (0-100) yang bisa digunakan untuk perankingan.
>
> 5. **Fleksibilitas aturan**: Rule base fuzzy bisa disesuaikan tanpa mengubah kode program, cukup memodifikasi tabel aturan.
>
> 6. **Meniru cara manusia menilai**: Dosen tidak menilai mahasiswa secara hitam-putih. Mereka mempertimbangkan banyak faktor secara bersamaan dengan nuansa — ini yang dilakukan fuzzy."

### 6.3 Kesimpulan

> "**Kesimpulan:**
>
> 1. Sistem fuzzy Mamdani telah berhasil diimplementasikan dalam aplikasi Laravel dengan 3 variabel input (Kehadiran, Nilai Tugas, Keaktifan Diskusi) dan 1 variabel output (Skor Evaluasi Kelulusan).
>
> 2. Terdapat **27 aturan fuzzy** yang mencakup semua kombinasi kemungkinan input, menghasilkan 4 kategori output: Tidak Lulus, Perlu Perbaikan, Lulus, dan Sangat Lulus.
>
> 3. Hasil perhitungan manual **sesuai** dengan hasil yang dihasilkan oleh aplikasi, membuktikan kebenaran implementasi.
>
> 4. Metode fuzzy Mamdani terbukti lebih **realistis dan adil** dibandingkan sistem penilaian konvensional, karena mampu menangani ambiguitas dan menghasilkan output yang granular.
>
> 5. Implementasi di Laravel menggunakan arsitektur **Service Layer** (FuzzyService) yang memisahkan logika bisnis dari controller, sehingga kode lebih **terorganisir dan mudah diuji**.
>
> Sekian presentasi saya. Terima kasih. Wassalamualaikum warahmatullahi wabarakatuh."

## Yang Ditampilkan di Video:
- **Slide Poin Analisis**: Tampilkan poin-poin keunggulan fuzzy
- **Demo Aplikasi**: Tampilkan beberapa data mahasiswa dengan hasil fuzzy berbeda
- **Perbandingan**: Jika mungkin, tampilkan perbandingan hasil fuzzy vs if-else biasa
- **Penutup**: Kembali ke slide identitas

---

# DURASI VIDEO YANG DISARANKAN

| Segmen | Durasi | Konten |
|--------|--------|--------|
| 1. Pendahuluan | 1:30 | Identitas, login, overview |
| 2. Variabel Fuzzy | 3:30 | Input/output, himpunan, fungsi keanggotaan |
| 3. Rule Base | 3:00 | 27 aturan, penjelasan logika |
| 4. Perhitungan Manual | 7:00 | Fuzzifikasi, inferensi, agregasi, defuzzifikasi |
| 5. Implementasi Laravel | 7:00 | Model, Migration, Controller, Service, View, Flowchart |
| 6. Analisis & Kesimpulan | 3:00 | Mengapa Mamdani, keunggulan fuzzy, kesimpulan |
| **Total** | **~25 menit** | |

---

# CHECKLIST YANG HARUS DITAMPILKAN SAAT VIDEO

- [ ] Login ke aplikasi Laravel
- [ ] Navigasi ke menu Fuzzy
- [ ] Form input fuzzy (create)
- [ ] Proses input data mahasiswa + 3 variabel
- [ ] Hasil detail perhitungan fuzzy (show)
- [ ] Fuzzifikasi (tabel derajat keanggotaan)
- [ ] Rule evaluation (tabel 27 rules)
- [ ] Agregasi output (tabel max per himpunan)
- [ ] Defuzzifikasi COG (rumus dan hasil)
- [ ] Kategori hasil (badge warna)
- [ ] Dashboard grafik (bar, doughnut, radar)
- [ ] Kode source di VS Code/editor
  - [ ] FuzzyService.php
  - [ ] FuzzyController.php
  - [ ] FuzzyResult.php (Model)
  - [ ] Migration file
  - [ ] Routes
- [ ] Bandingkan hasil manual vs aplikasi
- [ ] Kesimpulan


