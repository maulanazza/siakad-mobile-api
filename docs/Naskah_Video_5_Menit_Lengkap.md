# NASKAH VIDEO UTS — Logika Fuzzy Mamdani (Durasi ~5 Menit)

## Studi Kasus: Manajemen Belajar — Prediksi Kelulusan Mata Kuliah
### Sistem Informasi Akademik Berbasis Laravel

---

## JADWAL WAKTU

| Segmen | Waktu | Pokok Bahasan |
|--------|-------|---------------|
| 1 | 0:00 – 0:25 | Pembukaan & Identitas |
| 2 | 0:25 – 1:30 | Variabel Fuzzy (Input & Output) |
| 3 | 1:30 – 2:15 | Rule Base / Aturan Fuzzy |
| 4 | 2:15 – 3:30 | Perhitungan Manual (Inferensi & Defuzzifikasi) |
| 5 | 3:30 – 4:20 | Rancangan Implementasi di Laravel |
| 6 | 4:20 – 5:00 | Analisis & Kesimpulan |

---

# ═══════════════════════════════════════════════════════════
# SEGMENT 1 — PEMBUKAAN & IDENTITAS
# Waktu: 0:00 – 0:25 (25 detik)
# ═══════════════════════════════════════════════════════════

## NARASI:

> "Assalamualaikum warahmatullahi wabarakatuh. Perkenalkan saya [Nama Lengkap], NIM [NIM Genap], program studi [Prodi]. Pada kesempatan ini saya akan mempresentasikan UTS mata kuliah [Nama Kuliah], yaitu implementasi **Logika Fuzzy Mamdani** pada aplikasi **Sistem Informasi Akademik** berbasis Laravel.
>
> Studi kasus yang saya ambil adalah **Manajemen Belajar**, yaitu prediksi kelulusan mata kuliah berdasarkan kehadiran, nilai tugas, dan keaktifan diskusi. Metode yang digunakan adalah **Mamdani** dengan defuzzifikasi **Centroid**."

## TAMPILAN DI LAYAR:

**[0:00–0:10]** Overlay judul (slide/teks):
```
LOGIKA FUZZY MAMDANI — MANAJEMEN BELAJAR
Sistem Informasi Akademik | Laravel
[Nama Lengkap] | NIM: [NIM] | [Prodi]
```

**[0:10–0:25]** Buka browser, tampilan **halaman login** aplikasi Laravel → login dengan akun admin → masuk ke **dashboard utama**.

---

# ═══════════════════════════════════════════════════════════
# SEGMENT 2 — VARIABEL INPUT & OUTPUT FUZZY
# Waktu: 0:25 – 1:30 (65 detik)
# Soal No. 1: Himpunan fuzzy, domain, fungsi keanggotaan
# ═══════════════════════════════════════════════════════════

## NARASI:

> "Sistem fuzzy ini memiliki **3 variabel input** dan **1 variabel output**."
>
> "**Variabel 1: Kehadiran**, domain 0–100. Tiga himpunan fuzzy:
> - **Rendah** — fungsi linear turun, rumus μ = 1 jika x ≤ 20, μ = (60−x)/40 jika 20 < x < 60, μ = 0 jika x ≥ 60
> - **Sedang** — fungsi segitiga, rumus μ = 0 jika x ≤ 20, μ = (x−20)/30 jika 20 < x ≤ 50, μ = (80−x)/30 jika 50 < x < 80, μ = 0 jika x ≥ 80
> - **Tinggi** — fungsi linear naik, rumus μ = 0 jika x ≤ 40, μ = (x−40)/30 jika 40 < x < 70, μ = 1 jika x ≥ 70"
>
> "**Variabel 2: Nilai Tugas**, domain 0–100:
> - **Rendah** — linear turun, μ = 1 jika x ≤ 30, μ = (70−x)/40 jika 30 < x < 70, μ = 0 jika x ≥ 70
> - **Sedang** — segitiga, μ = 0 jika x ≤ 30, μ = (x−30)/25 jika 30 < x ≤ 55, μ = (90−x)/35 jika 55 < x < 90, μ = 0 jika x ≥ 90
> - **Tinggi** — linear naik, μ = 0 jika x ≤ 50, μ = (x−50)/25 jika 50 < x < 75, μ = 1 jika x ≥ 75"
>
> "**Variabel 3: Keaktifan Diskusi**, domain 0–100:
> - **Rendah** — linear turun, μ = 1 jika x ≤ 15, μ = (55−x)/40 jika 15 < x < 55, μ = 0 jika x ≥ 55
> - **Sedang** — segitiga, μ = 0 jika x ≤ 15, μ = (x−15)/35 jika 15 < x ≤ 50, μ = (85−x)/35 jika 50 < x < 85, μ = 0 jika x ≥ 85
> - **Tinggi** — linear naik, μ = 0 jika x ≤ 50, μ = (x−50)/25 jika 50 < x < 75, μ = 1 jika x ≥ 75"
>
> "**Variabel Output: Skor Evaluasi Kelulusan**, domain 0–100. Empat himpunan fuzzy:
> - **Tidak Lulus** (titik tengah 25) — linear turun
> - **Perlu Perbaikan** (titik tengah 50) — segitiga
> - **Lulus** (titik tengah 75) — segitiga
> - **Sangat Lulus** (titik tengah 95) — linear naik"

## TAMPILAN DI LAYAR:

**[0:25–0:40]** **Slide Tabel Ringkasan Variabel:**

```
┌────┬────────────────────┬──────┬─────────┬──────────────────────────┬──────────────────────┐
│ No │ Variabel           │ Tipe │ Domain  │ Himpunan Fuzzy           │ Fungsi Keanggotaan   │
├────┼────────────────────┼──────┼─────────┼──────────────────────────┼──────────────────────┤
│ 1  │ Kehadiran          │ Input│ [0,100] │ Rendah, Sedang, Tinggi   │ LinTurun, Segi, LinNaik│
│ 2  │ Nilai Tugas        │ Input│ [0,100] │ Rendah, Sedang, Tinggi   │ LinTurun, Segi, LinNaik│
│ 3  │ Keaktifan Diskusi  │ Input│ [0,100] │ Rendah, Sedang, Tinggi   │ LinTurun, Segi, LinNaik│
│ 4  │ Skor Kelulusan     │Output│ [0,100] │ TidakLulus, PerluPerbaikan│ LinTurun,Segi,Segi,  │
│    │                    │      │         │ Lulus, SangatLulus        │ LinNaik              │
└────┴────────────────────┴──────┴─────────┴──────────────────────────┴──────────────────────┘
```

**[0:40–1:00]** **Slide Rumus 3 Fungsi Keanggotaan Dasar** (tampilkan bentuk grafis + rumus):

```
1. Linear Turun (Trapesium Kiri)      2. Segitiga              3. Linear Naik (Trapesium Kanan)
   1 _______                              /\                        _______ 1
    |       \                            /  \                            /
    |        \                          /    \                          /
    |         \                        /      \                        /
  0 |__________\__                 0 _/________\__ 0              ____/
        a    b                           a   b   c                  a    b

μ = 1        (x ≤ a)        μ = 0         (x ≤ a)          μ = 0        (x ≤ a)
μ = (b-x)/(b-a)  (a<x<b)   μ = (x-a)/(b-a) (a<x≤b)        μ = (x-a)/(b-a)  (a<x<b)
μ = 0        (x ≥ b)        μ = (c-x)/(c-b) (b<x<c)        μ = 1        (x ≥ b)
                             μ = 0         (x ≥ c)
```

**[1:00–1:15]** **Slide Grafik Fungsi Keanggotaan** — tampilkan 3 grafik berikut:
1. Grafik Kehadiran: 3 kurva (Rendah=trapesium kiri, Sedang=segitiga puncak 50, Tinggi=trapesium kanan)
2. Grafik Nilai Tugas: 3 kurva (puncak berbeda)
3. Grafik Output: 4 kurva (Tidak Lulus, Perlu Perbaikan, Lulus, Sangat Lulus)

**[1:15–1:30]** Buka file `app/Services/FuzzyService.php` di editor → tunjukkan **baris fungsi keanggotaan**:
```php
private function linearTurun(float $x, float $a, float $b): float
private function segitiga(float $x, float $a, float $b, float $c): float
private function linearNaik(float $x, float $a, float $b): float
```
Dan **fuzzifikasi** 3 input:
```php
public function fuzzifikasiKehadiran(float $x): array
public function fuzzifikasiNilaiTugas(float $x): array
public function fuzzifikasiKeaktifanDiskusi(float $x): array
```

---

# ═══════════════════════════════════════════════════════════
# SEGMENT 3 — RULE BASE / ATURAN FUZZY
# Waktu: 1:30 – 2:15 (45 detik)
# Soal No. 2: Minimal 8 aturan IF-THEN (Mamdani)
# ═══════════════════════════════════════════════════════════

## NARASI:

> "Selanjutnya adalah **Rule Base**. Karena ada 3 variabel input dengan masing-masing 3 himpunan fuzzy, maka total kombinasi adalah 3 × 3 × 3 = **27 aturan IF-THEN**. Berikut beberapa aturan representatif:"
>
> "Aturan 1: JIKA kehadiran rendah DAN nilai tugas rendah DAN keaktifan rendah MAKA **Tidak Lulus**.
> Aturan 5: JIKA kehadiran rendah DAN nilai tugas sedang DAN keaktifan sedang MAKA **Perlu Perbaikan**.
> Aturan 8: JIKA kehadiran sedang DAN nilai tugas sedang DAN keaktifan sedang MAKA **Perlu Perbaikan**.
> Aturan 18: JIKA kehadiran sedang DAN nilai tugas sedang DAN keaktifan tinggi MAKA **Lulus**.
> Aturan 21: JIKA kehadiran rendah DAN nilai tugas tinggi DAN keaktifan tinggi MAKA **Lulus**.
> Aturan 24: JIKA kehadiran tinggi DAN nilai tugas tinggi DAN keaktifan tinggi MAKA **Sangat Lulus**.
> Aturan 25: JIKA kehadiran sedang DAN nilai tugas tinggi DAN keaktifan tinggi MAKA **Sangat Lulus**."
>
> "Logika penentuan output: jika semua input rendah → Tidak Lulus. Jika kombinasi rendah dan sedang → Perlu Perbaikan. Jika kombinasi sedang dan tinggi → Lulus. Jika semua tinggi atau mayoritas tinggi → Sangat Lulus."

## TAMPILAN DI LAYAR:

**[1:30–2:00]** **Slide Tabel Rule Base** (tampilkan tabel lengkap 27 aturan):

```
┌─────┬───────────┬───────────┬──────────────┬────────────────┐
│ No  │ Kehadiran │ NilaiTugas│ Keaktifan    │ Output         │
├─────┼───────────┼───────────┼──────────────┼────────────────┤
│  1  │ Rendah    │ Rendah    │ Rendah       │ Tidak Lulus    │
│  2  │ Rendah    │ Rendah    │ Sedang       │ Tidak Lulus    │
│  3  │ Rendah    │ Sedang    │ Rendah       │ Tidak Lulus    │
│  4  │ Sedang    │ Rendah    │ Rendah       │ Tidak Lulus    │
│  5  │ Rendah    │ Sedang    │ Sedang       │ Perlu Perbaikan│
│  6  │ Sedang    │ Rendah    │ Sedang       │ Perlu Perbaikan│
│  7  │ Sedang    │ Sedang    │ Rendah       │ Perlu Perbaikan│
│  8  │ Sedang    │ Sedang    │ Sedang       │ Perlu Perbaikan│
│  9  │ Rendah    │ Rendah    │ Tinggi       │ Perlu Perbaikan│
│ 10  │ Rendah    │ Tinggi    │ Rendah       │ Perlu Perbaikan│
│ 11  │ Tinggi    │ Rendah    │ Rendah       │ Perlu Perbaikan│
│ 12  │ Rendah    │ Sedang    │ Tinggi       │ Perlu Perbaikan│
│ 13  │ Rendah    │ Tinggi    │ Sedang       │ Perlu Perbaikan│
│ 14  │ Sedang    │ Rendah    │ Tinggi       │ Perlu Perbaikan│
│ 15  │ Sedang    │ Tinggi    │ Rendah       │ Perlu Perbaikan│
│ 16  │ Tinggi    │ Rendah    │ Sedang       │ Perlu Perbaikan│
│ 17  │ Tinggi    │ Sedang    │ Rendah       │ Perlu Perbaikan│
│ 18  │ Sedang    │ Sedang    │ Tinggi       │ Lulus          │
│ 19  │ Sedang    │ Tinggi    │ Sedang       │ Lulus          │
│ 20  │ Tinggi    │ Sedang    │ Sedang       │ Lulus          │
│ 21  │ Rendah    │ Tinggi    │ Tinggi       │ Lulus          │
│ 22  │ Tinggi    │ Rendah    │ Tinggi       │ Lulus          │
│ 23  │ Tinggi    │ Tinggi    │ Rendah       │ Lulus          │
│ 24  │ Tinggi    │ Tinggi    │ Tinggi       │ Sangat Lulus   │
│ 25  │ Sedang    │ Tinggi    │ Tinggi       │ Sangat Lulus   │
│ 26  │ Tinggi    │ Sedang    │ Tinggi       │ Sangat Lulus   │
│ 27  │ Tinggi    │ Tinggi    │ Sedang       │ Sangat Lulus   │
└─────┴───────────┴───────────┴──────────────┴────────────────┘
```

**[2:00–2:15]** Buka `FuzzyService.php` → tunjukkan fungsi `ruleBase()` yang berisi array 27 aturan di atas. Highlight beberapa rule:
```php
return [
    ['Rendah',  'Rendah',  'Rendah',  'Tidak Lulus'],     // Rule 1
    ['Rendah',  'Sedang',  'Sedang',  'Perlu Perbaikan'],  // Rule 5
    ['Sedang',  'Sedang',  'Sedang',  'Perlu Perbaikan'],  // Rule 8
    ['Sedang',  'Sedang',  'Tinggi',  'Lulus'],            // Rule 18
    ['Rendah',  'Tinggi',  'Tinggi',  'Lulus'],            // Rule 21
    ['Tinggi',  'Tinggi',  'Tinggi',  'Sangat Lulus'],     // Rule 24
    // ... 27 rules total
];
```

---

# ═══════════════════════════════════════════════════════════
# SEGMENT 4 — PERHITUNGAN MANUAL (INFERENSI & DEFUZZIFIKASI)
# Waktu: 2:15 – 3:30 (75 detik)
# Soal No. 3: Fuzzifikasi → Rule Eval → Agregasi → Defuzzifikasi
# ═══════════════════════════════════════════════════════════

## NARASI:

> "Sekarang kita hitung **manual** menggunakan data mahasiswa nyata dari sistem."
>
> "**Data mahasiswa: Nama Ahmad Rizki, NIM 2024002, Kehadiran 75%, Nilai Tugas 80, Keaktifan Diskusi 65.**"
>
> "**Langkah 1 — Fuzzifikasi:**"
>
> "Kehadiran = 75:
> - μ_Rendah(75) = 0 (karena 75 ≥ 60)
> - μ_Sedang(75) = (80−75)/30 = 5/30 = **0.1667**
> - μ_Tinggi(75) = 1 (karena 75 ≥ 70)"
>
> "Nilai Tugas = 80:
> - μ_Rendah(80) = 0 (karena 80 ≥ 70)
> - μ_Sedang(80) = (90−80)/35 = 10/35 = **0.2857**
> - μ_Tinggi(80) = 1 (karena 80 ≥ 75)"
>
> "Keaktifan Diskusi = 65:
> - μ_Rendah(65) = 0 (karena 65 ≥ 55)
> - μ_Sedang(65) = (85−65)/35 = 20/35 = **0.5714**
> - μ_Tinggi(65) = (65−50)/25 = 15/25 = **0.6000**"
>
> "**Langkah 2 — Evaluasi Rule:** Karena μ_Rendah untuk ketiga input bernilai 0, maka semua rule yang mengandung 'Rendah' pasti menghasilkan MIN = 0. Hanya rule dengan kombinasi Sedang dan Tinggi yang aktif:"
>
> "Rule 18: MIN(0.1667, 0.2857, 0.6000) = **0.1667** → Lulus
> Rule 19: MIN(0.1667, 1.0000, 0.5714) = **0.1667** → Lulus
> Rule 20: MIN(1.0000, 0.2857, 0.5714) = **0.2857** → Lulus
> Rule 25: MIN(0.1667, 1.0000, 0.6000) = **0.1667** → Sangat Lulus
> Rule 26: MIN(1.0000, 0.2857, 0.6000) = **0.2857** → Sangat Lulus
> Rule 27: MIN(1.0000, 1.0000, 0.5714) = **0.5714** → Sangat Lulus"
>
> "**Langkah 3 — Agregasi (MAX per himpunan output):**
> - μ(Lulus) = MAX(0.1667, 0.1667, 0.2857) = **0.2857**
> - μ(Sangat Lulus) = MAX(0.1667, 0.2857, 0.5714) = **0.5714**"
>
> "**Langkah 4 — Defuzzifikasi Centroid (COG):**
> COG = Σ(μ × yi) / Σ(μ) = (0.2857 × 75 + 0.5714 × 95) / (0.2857 + 0.5714) = 75.71 / 0.8571 = **88.33**"
>
> "Hasil: **Skor 88.33**, kategori **Sangat Lulus**."

## TAMPILAN DI LAYAR:

**[2:15–2:30]** **Slide: Data Contoh Kasus**
```
DATA MAHASISWA
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Nama                : Ahmad Rizki
NIM                 : 2024002
Kehadiran           : 75%
Nilai Tugas         : 80
Keaktifan Diskusi   : 65
```

**[2:30–2:50]** **Slide: Langkah 1 — Fuzzifikasi**
```
FUZZIFIKASI
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Input           │ μ(Rendah) │ μ(Sedang) │ μ(Tinggi)
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Kehadiran = 75  │   0.0000  │   0.1667  │   1.0000
Nilai Tugas = 80│   0.0000  │   0.2857  │   1.0000
Keaktifan = 65  │   0.0000  │   0.5714  │   0.6000
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
```

**[2:50–3:05]** **Slide: Langkah 2 — Evaluasi Rule** (hanya rule aktif):
```
EVALUASI RULE (strength > 0)
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Rule │ IF Kehadiran AND Tugas AND Diskusi THEN Output  │ MIN │ Output
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
 18  │ IF Sedang   AND Sedang AND Tinggi  THEN Lulus   │0.1667│ Lulus
 19  │ IF Sedang   AND Tinggi AND Sedang  THEN Lulus   │0.1667│ Lulus
 20  │ IF Tinggi   AND Sedang AND Sedang  THEN Lulus   │0.2857│ Lulus
 25  │ IF Sedang   AND Tinggi AND Tinggi  THEN Sangat Lulus│0.1667│ Sangat Lulus
 26  │ IF Tinggi   AND Sedang AND Tinggi  THEN Sangat Lulus│0.2857│ Sangat Lulus
 27  │ IF Tinggi   AND Tinggi AND Sedang  THEN Sangat Lulus│0.5714│ Sangat Lulus
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Rule lain = 0 (karena μ_Rendah = 0)
```

**[3:05–3:15]** **Slide: Langkah 3 — Agregasi + Langkah 4 — Defuzzifikasi**
```
AGREGASI (MAX per himpunan output)
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Himpunan Output   │ Rule Aktif              │ MAX μ
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Tidak Lulus       │ -                       │ 0
Perlu Perbaikan   │ -                       │ 0
Lulus             │ R18,R19,R20             │ 0.2857
Sangat Lulus      │ R25,R26,R27             │ 0.5714
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

DEFUZZIFIKASI — Centroid (COG)
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Himpunan Output   │ μ(Agregasi) │ yi(titik tengah)│ μ × yi
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Tidak Lulus       │ 0           │ 25              │ 0
Perlu Perbaikan   │ 0           │ 50              │ 0
Lulus             │ 0.2857      │ 75              │ 21.4275
Sangat Lulus      │ 0.5714      │ 95              │ 54.2830
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
TOTAL             │ 0.8571      │                 │ 75.7105

COG = 75.7105 / 0.8571 = 88.33
Kategori: SANGAT LULUS (≥ 80)
```

**[3:15–3:30]** **Demo di aplikasi Laravel:**
- Buka `/fuzzy/create` → isikan data: Kehadiran=75, Nilai Tugas=80, Keaktifan=65
- Klik "Hitung" → halaman detail muncul
- Tunjukkan: **hasil fuzzy = 88.33, kategori = Sangat Lulus**
- Katakan: "Perhatikan, hasil aplikasi **sama persis** dengan perhitungan manual kita"

---

# ═══════════════════════════════════════════════════════════
# SEGMENT 5 — RANCANGAN IMPLEMENTASI DI LARAVEL
# Waktu: 3:30 – 4:20 (50 detik)
# Soal No. 4: Model, Migration, Controller, View, ERD, Flowchart
# ═══════════════════════════════════════════════════════════

## NARASI:

> "Sekarang saya jelaskan **rancangan implementasi di Laravel**."
>
> "**ERD**: Tabel `fuzzy_results` memiliki relasi one-to-many dengan tabel `mahasiswa`. Kolom: id, mahasiswa_id (FK), kehadiran, nilai_tugas, keaktifan_diskusi, hasil_fuzzy, kategori, timestamps."
>
> "**Struktur file**: Model `FuzzyResult.php` untuk Eloquent. Migration untuk membuat tabel. `FuzzyService.php` berisi seluruh logika fuzzy. `FuzzyController.php` mengelola HTTP request. Tiga view: index (dashboard grafik), create (form input), show (detail perhitungan)."
>
> "**Alur program**: User buka form → pilih mahasiswa + input 3 variabel → submit → Controller validasi input → panggil `FuzzyService->hitung()` → fuzzifikasi → evaluasi 27 rule → agregasi → defuzzifikasi COG → simpan ke database → redirect ke halaman detail."

## TAMPILAN DI LAYAR:

**[3:30–3:45]** **Slide ERD:**
```
┌─────────────────────┐        ┌─────────────────────────────┐
│     MAHASISWA       │        │      FUZZY_RESULTS          │
├─────────────────────┤        ├─────────────────────────────┤
│ id          PK      │  1  *  │ id                PK        │
│ nim         UK      │◄───────│ mahasiswa_id      FK        │
│ nama                │        │ kehadiran         (float)   │
│ prodi               │        │ nilai_tugas       (float)   │
│ fakultas            │        │ keaktifan_diskusi (float)   │
│ user_id     FK      │        │ hasil_fuzzy       (double)  │
└─────────────────────┘        │ kategori          (string)  │
                               │ created_at / updated_at     │
                               └─────────────────────────────┘
```

**[3:45–4:00]** **Slide Struktur File:**
```
app/
├── Models/
│   └── FuzzyResult.php
├── Services/
│   └── FuzzyService.php          ← Logika fuzzy utama
├── Http/Controllers/
│   └── FuzzyController.php
resources/views/fuzzy/
├── index.blade.php               ← Dashboard + grafik Chart.js
├── create.blade.php              ← Form input
└── show.blade.php                ← Detail perhitungan
database/migrations/
└── ..._alter_fuzzy_results_table.php
routes/web.php
└── Route::resource('/fuzzy', FuzzyController)
```

**[4:00–4:20]** **Slide Flowchart Alur Program:**
```
┌──────────────────────────┐
│ User buka /fuzzy/create  │
└────────────┬─────────────┘
             ▼
┌──────────────────────────┐
│ Input: Pilih mahasiswa,  │
│ kehadiran, tugas, diskusi│
└────────────┬─────────────┘
             ▼
┌──────────────────────────┐
│ POST /fuzzy (Validasi)   │
└────────────┬─────────────┘
             ▼
┌──────────────────────────┐
│ FuzzyService->hitung()   │
│  1. Fuzzifikasi (3 input)│
│  2. Evaluasi 27 Rules    │
│  3. Agregasi (MAX)       │
│  4. Defuzzifikasi (COG)  │
└────────────┬─────────────┘
             ▼
┌──────────────────────────┐
│ Simpan ke fuzzy_results  │
└────────────┬─────────────┘
             ▼
┌──────────────────────────┐
│ Redirect → /fuzzy/{id}   │
│ Tampilkan detail hasil   │
└──────────────────────────┘
```

---

# ═══════════════════════════════════════════════════════════
# SEGMENT 6 — ANALISIS & KESIMPULAN
# Waktu: 4:20 – 5:00 (40 detik)
# Soal No. 5: Mengapa Mamdani, Manfaat Fuzzy vs Konvensional
# ═══════════════════════════════════════════════════════════

## NARASI:

> "Terakhir, **analisis dan kesimpulan**."
>
> "**Mengapa Mamdani?** Karena Mamdani menggunakan fungsi keanggotaan fuzzy pada output, sehingga hasilnya bisa diinterpretasikan dalam bahasa manusia seperti 'Lulus' atau 'Sangat Lulus'. Rule IF-THEN-nya intuitif dan meniru cara dosen berpikir. Transparan di setiap langkah perhitungan."
>
> "**Manfaat fuzzy dibandingkan if-else biasa:**"
>
> "**Pertama**, mengatasi ambiguitas batas — dalam if-else, perbedaan 1% bisa mengubah kategori total. Fuzzy memberikan transisi gradual."
>
> "**Kedua**, menangani ketidakpastian data — fuzzy menggunakan derajat keanggotaan alih-alih batas kaku."
>
> "**Ketiga**, mengkombinasikan 3 input secara seimbang — if-else sederhana sulit melakukan ini."
>
> "**Keempat**, menghasilkan skor granular 0-100 untuk peringkatan, bukan sekadar label Lulus/Tidak Lulus."
>
> "**Kesimpulan**: Logika Fuzzy Mamdani terbukti lebih realistis, adil, dan transparan untuk prediksi kelulusan dibandingkan sistem konvensional. Terima kasih, Wassalamualaikum."

## TAMPILAN DI LAYAR:

**[4:20–4:35]** **Slide: Mengapa Mamdani?**
```
MENGAPA METODE MAMDANI?
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
1. Output fuzzy → bisa diinterpretasikan
   dalam bahasa manusia
2. Rule IF-THEN intuitif, meniru cara dosen
3. Transparan di setiap langkah perhitungan
4. Cocok untuk prediksi dengan multi-kategori
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
```

**[4:35–4:50]** **Slide: Keunggulan Fuzzy vs If-Else**
```
FUZZY vs IF-ELSE KONVENSIONAL
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
│ Aspek                │ If-Else     │ Fuzzy
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
│ Batas kategori       │ Kritis/tajam│ Gradual
│ Ketidakpastian data  │ Tidak ditangani│ Ditangani
│ Multi-input          │ Sulit       │ Mudah (27 rules)
│ Output               │ Kategoris   │ Numerik (0-100)
│ Modifikasi           │ Ubah kode   │ Ubah tabel rules
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
```

**[4:50–4:55]** Tampilkan **dashboard grafik** di aplikasi Laravel (grafik bar perbandingan skor beberapa mahasiswa + doughnut distribusi kategori)

**[4:55–5:00]** **Slide Penutup:**
```
TERIMA KASIH

Logika Fuzzy Mamdani — Manajemen Belajar
Sistem Informasi Akademik | Laravel
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
[Nama Lengkap] | NIM: [NIM]
```

---

# CHECKLIST PERSIAPAN SEBELUM MEREKAM

## A. Aplikasi Laravel
- [ ] Aplikasi bisa dijalankan (`php artisan serve`)
- [ ] Database sudah ada data mahasiswa (minimal 3–5)
- [ ] Login credentials siap (admin)
- [ ] Sudah ada minimal 3 data hasil fuzzy dengan skor berbeda-beda

## B. Data Contoh untuk Perhitungan Manual
| Nama | Kehadiran | Tugas | Diskusi | Hasil Fuzzy | Kategori |
|------|-----------|-------|---------|-------------|----------|
| Ahmad Rizki | 75 | 80 | 65 | 88.33 | Sangat Lulus |
| [Nama 2] | 50 | 55 | 40 | ~50 | Perlu Perbaikan |
| [Nama 3] | 30 | 35 | 25 | ~28 | Tidak Lulus |

## C. Slide / Overlay
- [ ] Slide judul (identitas)
- [ ] Tabel ringkasan variabel fuzzy
- [ ] Rumus 3 fungsi keanggotaan (linear turun, segitiga, linear naik)
- [ ] Grafik fungsi keanggotaan (4 grafik: 3 input + 1 output)
- [ ] Tabel rule base 27 aturan
- [ ] Tabel fuzzifikasi contoh kasus
- [ ] Tabel evaluasi rule (hanya rule aktif)
- [ ] Tabel agregasi + rumus COG
- [ ] ERD fuzzy_results ↔ mahasiswa
- [ ] Struktur file Laravel
- [ ] Flowchart alur program
- [ ] Slide "Mengapa Mamdani"
- [ ] Tabel perbandingan Fuzzy vs If-Else
- [ ] Slide kesimpulan + penutup

## D. File Kode (siap dibuka di editor)
- [ ] `app/Services/FuzzyService.php`
- [ ] `app/Http/Controllers/FuzzyController.php`
- [ ] `app/Models/FuzzyResult.php`
- [ ] `database/migrations/..._alter_fuzzy_results_table.php`
- [ ] `routes/web.php` (bagian fuzzy)

## E. Halaman Web (siap di browser)
- [ ] Dashboard `/fuzzy` (dengan grafik)
- [ ] Form input `/fuzzy/create`
- [ ] Detail hasil `/fuzzy/{id}` (dengan perhitungan lengkap)

## F. Tools Merekam
- [ ] Screen recorder (OBS / Camtasia)
- [ ] Microphone jelas
- [ ] Editor video (untuk gabungkan + tambah overlay)
