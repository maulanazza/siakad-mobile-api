# NASKAH VIDEO 5 MENIT - Analisis & Kesimpulan Logika Fuzzy Mamdani

## Studi Kasus: Manajemen Belajar (NIM Genap)
### Prediksi Kelulusan Mata Kuliah - Sistem Informasi Akademik Laravel

---

## RINGKASAN DURASI

| Segmen | Waktu | Konten |
|--------|-------|--------|
| 1. Pembukaan | 0:00 - 0:20 | Judul + judul segmen |
| 2. Mengapa Mamdani | 0:20 - 1:50 | Alasan pemilihan metode Mamdani |
| 3. Demo Singkat Aplikasi | 1:50 - 2:40 | Tampilan hasil fuzzy di Laravel |
| 4. Keunggulan Fuzzy vs If-Else | 2:40 - 4:10 | Perbandingan dengan bukti konkret |
| 5. Kesimpulan & Penutup | 4:10 - 5:00 | Kesimpulan akhir |

---

# SEGMENT 1: PEMBUKAAN (0:00 - 0:20)

## Narasi:

> "Assalamualaikum warahmatullahi wabarakatuh. Pada video ini, saya akan menjelaskan **analisis dan kesimpulan** dari implementasi Logika Fuzzy Mamdani pada Sistem Informasi Akademik berbasis Laravel, untuk studi kasus **Manajemen Belajar**."

## Yang Ditampilkan di Layar:

- **[0:00-0:05]** Overlay teks:
  ```
  ANALISIS & KESIMPULAN
  Logika Fuzzy Mamdani - Manajemen Belajar
  Sistem Informasi Akademik (Laravel)
  ```
- **[0:05-0:20]** Tampilan **dashboard halaman utama** aplikasi Laravel (halaman home/login) — screenshot atau tampilan langsung

---

# SEGMENT 2: MENGAPA METODE MAMDANI (0:20 - 1:50)

## Narasi:

> "Metode fuzzy yang digunakan dalam sistem ini adalah **Mamdani**, bukan Tsukamoto. Ada beberapa alasan utama mengapa Mamdani lebih cocok untuk kasus Manajemen Belajar."
>
> "**Pertama**, Mamdani menggunakan **fungsi keanggotaan fuzzy pada output**, sehingga hasilnya bisa diinterpretasikan dalam bentuk bahasa manusia seperti 'Lulus', 'Perlu Perbaikan', atau 'Sangat Lulus'. Ini sangat cocok untuk sistem akademik yang perlu menjelaskan hasil kepada dosen dan mahasiswa."
>
> "**Kedua**, aturan IF-THEN dalam Mamdani bersifat **intuitif dan mudah dipahami**. Contohnya: 'JIKA kehadiran tinggi DAN nilai tugas tinggi DAN keaktifan diskusi tinggi MAKA Sangat Lulus'. Aturan ini meniru cara berpikir manusia, khususnya cara dosen dalam menilai performa mahasiswa."
>
> "**Ketiga**, Mamdani memberikan **transparansi penuh** pada setiap langkah perhitungan — mulai dari fuzzifikasi, evaluasi rule, agregasi, hingga defuzzifikasi. Semua langkah ini bisa diverifikasi secara manual, sehingga cocok untuk kebutuhan akademik dan audit."
>
> "**Keempat**, untuk kasus prediksi kelulusan, output fuzzy dari Mamdani menghasilkan **skor numerik** (0-100) yang lebih granular dibandingkan output crisp langsung dari Tsukamoto. Skor ini bisa digunakan untuk **peringkatan** mahasiswa."
>
> "Sebagai perbandingan, metode **Tsukamoto** lebih cocok untuk kasus di mana output sudah berupa nilai crisp dan setiap rule memiliki fungsi keanggotaan output monoton. Untuk kasus manajemen belajar dengan 4 kategori output fuzzy, **Mamdani adalah pilihan yang tepat**."

## Yang Ditampilkan di Layar:

- **[0:20-0:35]** Overlay/Slide teks dengan judul:
  ```
  MENGAPA METODE MAMDANI?
  ```
  Tampilkan poin-poin:
  ```
  1. Output menggunakan fuzzy (bukan crisp langsung)
  2. Rule IF-THEN intuitif, meniru cara manusia berpikir
  3. Transparansi penuh di setiap langkah perhitungan
  4. Menghasilkan skor granular (0-100) untuk peringkatan
  ```

- **[0:35-0:55]** **Slide perbandingan** tabel:

  | Aspek | Mamdani | Tsukamoto |
  |-------|---------|-----------|
  | Output | Fuzzy (4 kategori) | Crisp (numerik) |
  | Interpretasi | Bahasa manusia | Angka langsung |
  | Transparansi | Tinggi (bisa manual) | Sedang |
  | Rule IF-THEN | Intuitif | Monoton |
  | Cocok untuk | Sistem prediksi/penilaian | Optimasi numerik |

- **[0:55-1:15]** Buka file `app/Services/FuzzyService.php`, tunjukkan:
  - Baris fungsi `ruleBase()` → tunjukkan contoh rule:
    ```php
    ['Tinggi', 'Tinggi', 'Tinggi', 'Sangat Lulus'],
    ['Rendah', 'Rendah', 'Rendah', 'Tidak Lulus'],
    ```
  - Baris fungsi `hitung()` → tunjukkan alur: fuzzifikasi → rules → agregasi → defuzzifikasi

- **[1:15-1:35]** **Slide rumus** fungsi keanggotaan dasar yang digunakan:

  ```
  Linear Turun (Trapesium Kiri):
  μ(x) = 1 jika x ≤ a
  μ(x) = (b - x)/(b - a) jika a < x < b
  μ(x) = 0 jika x ≥ b

  Segitiga:
  μ(x) = 0 jika x ≤ a
  μ(x) = (x - a)/(b - a) jika a < x ≤ b
  μ(x) = (c - x)/(c - b) jika b < x < c
  μ(x) = 0 jika x ≥ c

  Linear Naik (Trapesium Kanan):
  μ(x) = 0 jika x ≤ a
  μ(x) = (x - a)/(b - a) jika a < x < b
  μ(x) = 1 jika x ≥ b
  ```

- **[1:35-1:50]** **Slide grafik** fungsi keanggotaan (3 gambar grafik):
  - Kehadiran: 3 kurva (Rendah=S turun, Sedang=Segitiga, Tinggi=S naik)
  - Nilai Tugas: 3 kurva serupa
  - Keaktifan Diskusi: 3 kurva serupa
  - Skor Output: 4 kurva (Tidak Lulus, Perlu Perbaikan, Lulus, Sangat Lulus)

---

# SEGMENT 3: DEMO SINGKAT APLIKASI (1:50 - 2:40)

## Narasi:

> "Sekarang saya tunjukkan bagaimana fuzzy ini bekerja di dalam aplikasi Laravel yang sudah saya bangun."
>
> "Ini adalah **halaman input fuzzy**. Di sini admin atau dosen bisa memilih mahasiswa, lalu mengisi tiga variabel input: kehadiran, nilai tugas, dan keaktifan diskusi — masing-masing dengan skala 0 hingga 100."
>
> "Setelah di-submit, sistem akan memproses perhitungan fuzzy secara otomatis. Dan hasilnya ditampilkan di **halaman detail**. Perhatikan — di sini terlihat:
> - **Fuzzifikasi**: derajat keanggotaan untuk setiap variabel input
> - **Rule Evaluation**: 27 aturan yang aktif, dengan firing strength masing-masing
> - **Agregasi**: gabungan hasil untuk setiap kategori output
> - **Defuzzifikasi COG**: rumus centroid menghasilkan skor akhir
>
> "Semua perhitungan ini **sesuai 100%** dengan perhitungan manual yang sudah saya jelaskan di segmen sebelumnya."

## Yang Ditampilkan di Layar:

- **[1:50-2:05]** Buka browser → halaman **`/fuzzy/create`** (form input)
  - Tampilkan form dengan:
    - Dropdown pilih mahasiswa
    - Input Kehadiran (misal: 75)
    - Input Nilai Tugas (misal: 80)
    - Input Keaktifan Diskusi (misal: 65)
  - Klik tombol "Hitung" / "Proses"

- **[2:05-2:20]** Halaman **`/fuzzy/{id}`** (detail hasil):
  - Tampilkan **card Fuzzifikasi** — progress bar atau tabel derajat keanggotaan
    ```
    Kehadiran: Rendah=0.00, Sedang=0.17, Tinggi=1.00
    Nilai Tugas: Rendah=0.00, Sedang=0.29, Tinggi=1.00
    Keaktifan: Rendah=0.00, Sedang=0.57, Tinggi=0.60
    ```

- **[2:20-2:30]** Tampilkan **card Rule Evaluation**:
  - Tabel 27 aturan, highlight baris yang strength > 0
  - Contoh:
    ```
    Rule 27: IF Tinggi AND Tinggi AND Sedang → Sangat Lulus (strength: 0.5714)
    Rule 26: IF Tinggi AND Sedang AND Tinggi → Sangat Lulus (strength: 0.2857)
    Rule 20: IF Tinggi AND Sedang AND Sedang → Lulus (strength: 0.2857)
    ```

- **[2:30-2:40]** Tampilkan **card Defuzzifikasi**:
  ```
  COG = (0.2857 × 75 + 0.5714 × 95) / (0.2857 + 0.5714)
      = 75.71
  Kategori: Sangat Lulus
  ```

---

# SEGMENT 4: KEUNGGULAN FUZZY vs IF-ELSE BIASA (2:40 - 4:10)

## Narasi:

> "Sekarang saya akan menjelaskan **manfaat utama** penerapan logika fuzzy dibandingkan sistem penilaian konvensional menggunakan if-else biasa."
>
> "**Pertama, mengatasi ambiguitas batas.**
> Dalam sistem if-else konvensional, batas antara 'lulus' dan 'tidak lulus' bersifat **kritis dan tajam**. Misalnya: mahasiswa dengan kehadiran 74% dinyatakan 'rendah', tapi kehadiran 75% langsung dinyatakan 'sedang'. Perbedaan 1% menghasilkan kategori yang sangat berbeda. Ini tidak realistis.
>
> Dengan fuzzy, transisi antara kategori bersifat **gradual**. Mahasiswa dengan kehadiran 75% memiliki derajat keanggotaan: Rendah = 0.00, Sedang = 0.17, Tinggi = 1.00. Jadi ada **percampuran kategori** yang wajar."
>
> "**Kedua, menangani ketidakpastian data.**
> Data kehadiran, nilai tugas, dan keaktifan diskusi memiliki **ketidakpastian dan variasi** alami. Tidak ada batas pasti kapan kehadiran mulai dianggap 'tinggi'. Fuzzy mampu memproses ketidakpastian ini dengan memberikan **derajat keanggotaan** alih-alih kategori kaku."
>
> "**Ketiga, kombinasi multi-input secara seimbang.**
> Sistem if-else sederhana sulit mengkombinasikan 3 input secara bersamaan. Biasanya hanya bisa mengevaluasi 1-2 kondisi. Fuzzy secara natural mengkombinasikan **semua 3 input** melalui 27 aturan, memberikan bobot yang fleksibel."
>
> "**Keempat, output lebih granular.**
> Alih-alih hanya 'Lulus' atau 'Tidak Lulus', fuzzy menghasilkan **skor numerik 0-100** yang bisa digunakan untuk peringkatan. Misal: skor 88.33 untuk mahasiswa A, skor 75.50 untuk mahasiswa B — keduanya 'Lulus', tapi A lebih unggul."
>
> "**Kelima, mudah dimodifikasi.**
> Rule base fuzzy bisa disesuaikan tanpa mengubah kode program. Jika ingin menambah kategori output atau mengubah batas himpunan, cukup modifikasi tabel aturan dan parameter fungsi keanggotaan."
>
> "**Keenam, meniru penilaian dosen nyata.**
> Dosen tidak menilai mahasiswa secara hitam-putih. Mereka mempertimbangkan banyak faktor secara bersamaan dengan nuansa — seperti kehadiran yang cukup tapi nilai tugas tinggi. Fuzzy meniru cara penilaian ini secara natural."

## Yang Ditampilkan di Layar:

- **[2:40-3:00]** **Slide judul**:
  ```
  KEUNGGULAN LOGIKA FUZZY
  vs Sistem Konvensional (If-Else)
  ```

- **[3:00-3:15]** **Slide Perbandingan: Ambiguitas Batas** dengan contoh konkret:

  ```
  CONTOH: Kehadiran 74% vs 75%

  ┌─────────────────────────────────────────────────┐
  │  IF-ELSE (Konvensional):                        │
  │  if (kehadiran >= 75) → "Sedang"                │
  │  else → "Rendah"                                │
  │                                                 │
  │  74% → "Rendah"  ← batas tajam, tidak realistis │
  │  75% → "Sedang"                                 │
  └─────────────────────────────────────────────────┘

  ┌─────────────────────────────────────────────────┐
  │  FUZZY (Logika Fuzzy):                          │
  │  74% → Rendah=0.05, Sedang=0.80, Tinggi=0.00   │
  │  75% → Rendah=0.00, Sedang=0.17, Tinggi=1.00   │
  │                                                 │
  │  Transisi GRADUAL, tidak ada batas kritis        │
  └─────────────────────────────────────────────────┘
  ```

- **[3:15-3:30]** **Slide 6 Poin Keunggulan** (tabel ringkas):

  | No | Keunggulan | If-Else Biasa | Logika Fuzzy |
  |----|-----------|---------------|-------------|
  | 1 | Ambiguitas batas | Kritis/tajam | Gradual/realistis |
  | 2 | Ketidakpastian data | Tidak ditangani | Ditangani dengan μ(x) |
  | 3 | Multi-input | Sulit (1-2 input) | Mudah (27 rules) |
  | 4 | Output | Kategoris (Lulus/Tidak) | Numerik (0-100) |
  | 5 | Modifikasi | Ubah kode program | Cukup ubah tabel rules |
  | 6 | Penilaian manusia | Hitam-putih | Nuansa/gradual |

- **[3:30-3:50]** **Demo konkret** di aplikasi Laravel:
  - Buka halaman **dashboard** `/fuzzy` → tunjukkan **grafik bar** perbandingan skor beberapa mahasiswa
  - Tunjukkan **grafik doughnut** distribusi kategori (Tidak Lulus, Perlu Perbaikan, Lulus, Sangat Lulus)
  - Highlight: "Perhatikan — skor-skor ini lebih granular daripada sekadar label Lulus/Tidak Lulus"

- **[3:50-4:10]** **Slide perbandingan visual** — Contoh 2 mahasiswa:

  ```
  MAHASISWA A: Kehadiran=80, Tugas=85, Diskusi=70
  → Skor Fuzzy: 82.50 → "Sangat Lulus"

  MAHASISWA B: Kehadiran=70, Tugas=75, Diskusi=60
  → Skor Fuzzy: 72.30 → "Lulus"

  Jika pakai IF-ELSE:
  Mahasiswa A: Lulus (≥75) ✓
  Mahasiswa B: Lulus (≥75) ✓
  → Keduanya dianggap SAMA, padahal A lebih unggul!
  ```

---

# SEGMENT 5: KESIMPULAN & PENUTUP (4:10 - 5:00)

## Narasi:

> "Sebagai kesimpulan:
>
> **Pertama**, sistem fuzzy Mamdani telah berhasil diimplementasikan dalam aplikasi Laravel menggunakan arsitektur **Service Layer**, yang memisahkan logika fuzzy dalam `FuzzyService.php` dari controller dan view. Ini membuat kode lebih **terorganisir dan mudah diuji**.
>
> **Kedua**, sistem memiliki **3 variabel input** (Kehadiran, Nilai Tugas, Keaktifan Diskusi) dan **1 variabel output** (Skor Evaluasi Kelulusan), dengan **27 aturan fuzzy** yang mencakup semua kombinasi kemungkinan.
>
> **Ketiga**, hasil perhitungan manual **100% sesuai** dengan hasil yang dihitung oleh aplikasi, membuktikan kebenaran implementasi.
>
> **Keempat**, metode fuzzy Mamdani terbukti lebih **realistis, adil, dan transparan** dibandingkan sistem penilaian konvensional, karena mampu menangani ambiguitas dan menghasilkan output yang granular.
>
> **Kelima**, penerapan fuzzy dalam sistem akademik memberikan **manfaat nyata** dalam membantu dosen dan operator做出 keputusan yang lebih baik tentang performa belajar mahasiswa.
>
> Sekian presentasi saya. Terima kasih. Wassalamualaikum warahmatullahi wabarakatuh."

## Yang Ditampilkan di Layar:

- **[4:10-4:25]** **Slide Kesimpulan**:
  ```
  KESIMPULAN

  1. Berhasil diimplementasikan di Laravel (Service Layer)
  2. 3 Input → 27 Rules → 1 Output (4 kategori)
  3. Hasil manual = Hasil aplikasi (100% sesuai)
  4. Lebih realistis, adil, dan transparan vs konvensional
  5. Manfaat nyata untuk keputusan akademik
  ```

- **[4:25-4:40]** **Demo cepat**: Tampilkan dashboard grafik
  - Grafik **radar** perbandingan input rata-rata
  - Grafik **stacked bar** per kategori per mahasiswa
  - Tunjukkan data lengkap di tabel

- **[4:40-4:55]** **Tampilan kode** di VS Code/editor:
  - Folder structure:
    ```
    app/
    ├── Models/FuzzyResult.php
    ├── Services/FuzzyService.php
    └── Http/Controllers/FuzzyController.php
    ```
  - Highlight: "Arsitektur terorganisir dengan pemisahan concern"

- **[4:55-5:00]** **Overlay penutup**:
  ```
  Terima Kasih

  Logika Fuzzy Mamdani - Manajemen Belajar
  Sistem Informasi Akademik (Laravel)
  ```

---

# CHECKLIST MATERIAL YANG HARUS DISIAPKAN

Sebelum merekam, pastikan material berikut sudah siap:

## 1. Aplikasi Laravel (Running)
- [ ] Aplikasi sudah bisa dijalankan (`php artisan serve`)
- [ ] Database sudah terisi data mahasiswa (minimal 3-5 data)
- [ ] Sudah ada data hasil fuzzy (atau buat data baru saat rekaman)
- [ ] Login credentials siap (admin/operator)

## 2. Data Contoh untuk Demo
- [ ] Minimal 3 data mahasiswa dengan skor fuzzy berbeda:
  - Mahasiswa A: Kehadiran=75, Tugas=80, Diskusi=65 → ~88 (Sangat Lulus)
  - Mahasiswa B: Kehadiran=50, Tugas=55, Diskusi=40 → ~50 (Perlu Perbaikan)
  - Mahasiswa C: Kehadiran=30, Tugas=35, Diskusi=25 → ~28 (Tidak Lulus)

## 3. Slide/Presentasi (Opsional tapi Disarankan)
- [ ] Slide judul (nama, NIM, prodi)
- [ ] Slide perbandingan Mamdani vs Tsukamoto (tabel)
- [ ] Slide grafik fungsi keanggotaan (3 input + 1 output)
- [ ] Slide rumus fungsi keanggotaan dasar
- [ ] Slide 6 poin keunggulan fuzzy vs if-else (tabel)
- [ ] Slide perbandingan konkret: 74% vs 75% (ambiguitas)
- [ ] Slide contoh: 2 mahasiswa dengan fuzzy vs if-else
- [ ] Slide kesimpulan (5 poin)
- [ ] Slide penutup

## 4. File Kode (Siap Ditampilkan)
- [ ] `app/Services/FuzzyService.php` — buka di editor
- [ ] `app/Http/Controllers/FuzzyController.php` — buka di editor
- [ ] `app/Models/FuzzyResult.php` — buka di editor
- [ ] Struktur folder project

## 5. Halaman Web Aplikasi (Siap di-Browser)
- [ ] Halaman dashboard `/fuzzy` (dengan grafik)
- [ ] Halaman input `/fuzzy/create`
- [ ] Halaman detail `/fuzzy/{id}` (dengan perhitungan detail)

---

# CATATAN REKAMAN

## Tips Merekam:
1. **Screen recording**: Gunakan OBS Studio atau Camtasia untuk merekam layar
2. **Audio**: Rekam narasi secara terpisah atau bersamaan; gunakan mic yang jelas
3. **Kecepatan bicara**: Normal (~150 kata/menit), jangan terlalu cepat
4. **Durasi**: Target 5 menit, toleransi ±30 detik
5. **Transisi**: Gunakan transisi sederhana (fade/cut) antar segmen
6. **Font**: Gunakan font monospace untuk kode, font sans-serif untuk slide

## Urutan Rekaman yang Disarankan:
1. Rekam slide/promp dulu (agar narasi konsisten)
2. Rekam demo aplikasi (login, input data, lihat hasil)
3. Rekam tampilan kode di editor
4. Gabungkan semua di editor video
5. Tambahkan overlay teks/judul

---

# SKENARIO DETAIL PER SEGMENT

## Segment 1 (0:00-0:20) — 20 detik
- **Detik 0-5**: Layar gelap → fade in ke judul overlay
- **Detik 5-20**: Transisi ke tampilan browser (halaman login aplikasi Laravel)

## Segment 2 (0:20-1:50) — 90 detik
- **Detik 20-35**: Slide "Mengapa Mamdani?" — 4 poin utama
- **Detik 35-55**: Slide tabel perbandingan Mamdani vs Tsukamoto
- **Detik 55-75**: Screen recording: buka `FuzzyService.php`, tunjukkan `ruleBase()` dan `hitung()`
- **Detik 75-95**: Slide rumus fungsi keanggotaan dasar
- **Detik 95-110**: Slide grafik fungsi keanggotaan (gambar)

## Segment 3 (1:50-2:40) — 50 detik
- **Detik 110-125**: Screen recording: buka form `/fuzzy/create`, isikan data
- **Detik 125-140**: Klik submit, halaman detail muncul — tampilkan fuzzifikasi
- **Detik 140-150**: Scroll ke rule evaluation — highlight rule aktif
- **Detik 150-160**: Scroll ke defuzzifikasi — tampilkan rumus COG dan hasil

## Segment 4 (2:40-4:10) — 90 detik
- **Detik 160-175**: Slide "Keunggulan Fuzzy vs If-Else" — judul
- **Detik 175-195**: Slide perbandingan konkret 74% vs 75%
- **Detik 195-210**: Slide tabel 6 poin keunggulan
- **Detik 210-230**: Screen recording: dashboard grafik di aplikasi
- **Detik 230-250**: Slide perbandingan 2 mahasiswa (fuzzy vs if-else)

## Segment 5 (4:10-5:00) — 50 detik
- **Detik 250-265**: Slide kesimpulan — 5 poin
- **Detik 265-280**: Screen recording: dashboard grafik cepat
- **Detik 280-290**: Tampilan VS Code — folder structure
- **Detik 290-300**: Fade out ke slide penutup
