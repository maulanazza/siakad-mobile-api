# NASKAH VIDEO UTS — Logika Fuzzy Mamdani (~5 Menit)
## Semua ditampilkan langsung dari Aplikasi Laravel (Tanpa PPT/Word)

---

## JADWAL WAKTU

| Segmen | Waktu | Yang Ditampilkan di Layar |
|--------|-------|---------------------------|
| 1. Pembukaan | 0:00 – 0:25 | Login → Dashboard |
| 2. Variabel Fuzzy | 0:25 – 1:30 | Halaman `/fuzzy/info` tab "Variabel" + tab "Grafik" |
| 3. Rule Base | 1:30 – 2:15 | Halaman `/fuzzy/info` tab "Rules" |
| 4. Perhitungan Manual | 2:15 – 3:30 | Form `/fuzzy/create` → Hasil `/fuzzy/{id}` |
| 5. Implementasi Laravel | 3:30 – 4:20 | Tab "ERD & Flowchart" + buka kode di editor |
| 6. Analisis & Kesimpulan | 4:20 – 5:00 | Tab "Analisis" |

---

# SEGMENT 1 — PEMBUKAAN (0:00 – 0:25)

## NARASI:

> "Assalamualaikum warahmatullahi wabarakatuh. Perkenalkan saya [Nama Lengkap], NIM [NIM Genap], dari prodi [Prodi]. Pada kesempatan ini saya akan mempresentasikan UTS mata kuliah [Nama Kuliah], yaitu implementasi Logika Fuzzy Mamdani pada aplikasi Sistem Informasi Akademik berbasis Laravel.
>
> Studi kasus yang saya ambil adalah Manajemen Belajar, yaitu prediksi kelulusan mata kuliah berdasarkan kehadiran, nilai tugas, dan keaktifan diskusi. Metode yang digunakan adalah Mamdani dengan defuzzifikasi Centroid."

## TAMPILAN DI LAYAR:

**[0:00–0:10]** Buka browser → tampilan halaman **login** aplikasi Laravel. Login dengan akun admin. Muncul **dashboard utama**.

**[0:10–0:25]** Klik menu **"Info Fuzzy"** di navbar. Tampilan masuk ke halaman `/fuzzy/info` — terlihat tab-tab: **Variabel | Grafik | Rules | ERD & Flowchart | Analisis**.

> "Berikut adalah halaman informasi fuzzy lengkap yang saya bangun di dalam aplikasi Laravel."

---

# SEGMENT 2 — VARIABEL INPUT & OUTPUT FUZZY (0:25 – 1:30)

## NARASI:

> "Sistem fuzzy ini memiliki 3 variabel input dan 1 variabel output. Mari kita bahas satu per satu."
>
> "**Variabel 1: Kehadiran**, domain 0–100 persentase. Tiga himpunan fuzzy:
> - **Rendah** menggunakan fungsi linear turun, rumusnya μ = 1 jika x ≤ 20, μ = (60−x)/40 jika 20 < x < 60, μ = 0 jika x ≥ 60.
> - **Sedang** menggunakan fungsi segitiga, rumusnya μ = 0 jika x ≤ 20, μ = (x−20)/30 jika 20 < x ≤ 50, μ = (80−x)/30 jika 50 < x < 80, μ = 0 jika x ≥ 80.
> - **Tinggi** menggunakan fungsi linear naik, rumusnya μ = 0 jika x ≤ 40, μ = (x−40)/30 jika 40 < x < 70, μ = 1 jika x ≥ 70."
>
> "**Variabel 2: Nilai Tugas**, domain 0–100. Himpunan Rendah-Sedang-Tinggi dengan fungsi keanggotaan serupa namun parameter berbeda."
>
> "**Variabel 3: Keaktifan Diskusi**, domain 0–100. Juga tiga himpunan fuzzy."
>
> "**Variabel Output: Skor Evaluasi Kelulusan**, domain 0–100. Empat himpunan: Tidak Lulus (titik tengah 25), Perlu Perbaikan (50), Lulus (75), dan Sangat Lulus (95)."

## TAMPILAN DI LAYAR:

**[0:25–0:50]** Klik tab **"Variabel"**. Layar menampilkan:
- **Tabel Variabel Input 1: Kehadiran** — 3 baris (Rendah/Sedang/Tinggi) dengan tipe fungsi dan rumus lengkap.
- **Tabel Variabel Input 2: Nilai Tugas** — serupa.
- **Tabel Variabel Input 3: Keaktifan Diskusi** — serupa.
- **Tabel Variabel Output: Skor Kelulusan** — 4 baris (Tidak Lulus/Perlu Perbaikan/Lulus/Sangat Lulus) dengan titik tengah dan rumus.
- **3 kartu fungsi keanggotaan dasar**: Linear Turun, Segitiga, Linear Naik — masing-masing dengan grafik ASCII dan rumus.

> "Semua rumus dan parameter fungsi keanggotaan bisa dilihat langsung di halaman ini."

**[0:50–1:15]** Klik tab **"Grafik"**. Layar menampilkan **4 grafik Chart.js interaktif**:
1. **Grafik Kehadiran** — 3 kurva berwarna (merah=kuning=hijau)
2. **Grafik Nilai Tugas** — 3 kurva
3. **Grafik Keaktifan Diskusi** — 3 kurva
4. **Grafik Output** — 4 kurva (merah=kuning=biru=hijau)

> "Di sini terlihat grafik fungsi keanggotaan untuk setiap variabel. Garis menunjukkan transisi gradual antar himpunan fuzzy."

**[1:15–1:30]** Hover mouse di atas grafik → muncul tooltip nilai μ(x) di titik tertentu. Tunjukkan bahwa di x=75 pada grafik Kehadiran, μ(Tinggi) = 1 dan μ(Sedang) ≈ 0.17.

> "Transisi gradual inilah yang membedakan fuzzy dari sistem if-else konvensional."

---

# SEGMENT 3 — RULE BASE / ATURAN FUZZY (1:30 – 2:15)

## NARASI:

> "Selanjutnya adalah Rule Base atau basis aturan fuzzy. Karena ada 3 variabel input dengan masing-masing 3 himpunan, maka total kombinasi adalah 3 × 3 × 3 = 27 aturan IF-THEN."
>
> "Aturan ditentukan berdasarkan logika:
> - Jika semua input rendah → Tidak Lulus
> - Jika kombinasi rendah dan sedang → Perlu Perbaikan
> - Jika kombinasi sedang dan tinggi → Lulus
> - Jika semua tinggi atau mayoritas tinggi → Sangat Lulus"
>
> "Contoh beberapa aturan:
> - Rule 1: JIKA kehadiran rendah DAN tugas rendah DAN diskusi rendah MAKA Tidak Lulus
> - Rule 8: JIKA kehadiran sedang DAN tugas sedang DAN diskusi sedang MAKA Perlu Perbaikan
> - Rule 18: JIKA kehadiran sedang DAN tugas sedang DAN diskusi tinggi MAKA Lulus
> - Rule 24: JIKA kehadiran tinggi DAN tugas tinggi DAN diskusi tinggi MAKA Sangat Lulus"

## TAMPILAN DI LAYAR:

**[1:30–2:00]** Klik tab **"Rules"**. Layar menampilkan:
- **Judul**: "Rule Base — 27 Aturan IF-THEN (Mamdani)"
- **Tabel lengkap 27 aturan** dengan kolom: No, Kehadiran, Nilai Tugas, Keaktifan Diskusi, Output
- Baris berwarna sesuai output: **merah** (Tidak Lulus, rule 1-4), **kuning** (Perlu Perbaikan, rule 5-17), **biru** (Lulus, rule 18-23), **hijau** (Sangat Lulus, rule 24-27)
- Di bawah tabel: box **"Logika Penentuan Output"** dengan penjelasan 4 kategori

> "Tabel 27 aturan lengkap bisa dilihat di sini. Perhatikan pewarnaan baris — merah untuk Tidak Lulus, kuning untuk Perlu Perbaikan, biru untuk Lulus, dan hijau untuk Sangat Lulus."

**[2:00–2:15]** Scroll ke bawah → tunjukkan box logika penjelasan output.

> "Logika ini dirancang meniru cara dosen menilai: semakin tinggi ketiga input, semakin baik prediksi kelulusan mahasiswa."

---

# SEGMENT 4 — PERHITUNGAN MANUAL (2:15 – 3:30)

## NARASI:

> "Sekarang kita akan melihat perhitungan fuzzy secara langsung di aplikasi. Kita gunakan data mahasiswa sebagai contoh."
>
> "Kita akan menginput data: Kehadiran 75, Nilai Tugas 80, Keaktifan Diskusi 65."

## TAMPILAN DI LAYAR:

**[2:15–2:30]** Klik tombol **"+ Evaluasi Baru"** atau buka halaman `/fuzzy/create`.
- Tampilkan form: dropdown pilih mahasiswa, input Kehadiran = **75**, Nilai Tugas = **80**, Keaktifan Diskusi = **65**.
- Klik tombol **"Hitung Fuzzy"**.

**[2:30–2:45]** Halaman `/fuzzy/{id}` muncul. Tampilkan **card "Data Mahasiswa & Input"** dan **card "Hasil Output"**:
- Skor fuzzy: **88.33**
- Kategori: **Sangat Lulus** (badge hijau)

> "Hasil perhitungan fuzzy menghasilkan skor 88.33 dengan kategori Sangat Lulus. Sekarang kita lihat detail perhitungannya."

**[2:45–3:00]** Scroll ke **card "Fuzzifikasi (Derajat Keanggotaan)"**:
- 3 tabel kecil berdampingan (Kehadiran, Nilai Tugas, Keaktifan Diskusi)
- Masing-masing menampilkan progress bar dan nilai μ untuk Rendah, Sedang, Tinggi
- Contoh Kehadiran=75: μ(Rendah)=0, μ(Sedang)=0.1667, μ(Tinggi)=1.0000

> "Ini adalah hasil fuzzifikasi. Nilai input crisp diubah menjadi derajat keanggotaan fuzzy. Perhatikan untuk Kehadiran 75%, μ(Tinggi) = 1 karena sudah mencapai ambang tinggi."

**[3:00–3:15]** Scroll ke **card "Evaluasi Rule (Fuzzy Inference)"**:
- Tabel 27 baris, kolom: #, Rule, μ(Kehadiran), μ(Tugas), μ(Diskusi), Min (α-cut), Output
- **Baris yang strength > 0 ditandai hijau** (rule aktif)
- Contoh: Rule 27 strength = 0.5714, Rule 26 strength = 0.2857

> "Ini adalah tabel evaluasi 27 aturan. Perhatikan baris yang berwarna hijau — itu adalah aturan yang aktif (firing strength > 0). Operator MIN digunakan untuk menghitung firing strength setiap aturan."

**[3:15–3:30]** Scroll ke **card "Agregasi & Defuzzifikasi (Centroid/COG)"**:
- Tabel agregasi: MAX per himpunan output (Lulus=0.2857, Sangat Lulus=0.5714)
- Rumus COG: COG = (0.2857 × 75 + 0.5714 × 95) / (0.2857 + 0.5714) = **88.33**
- Badge kategori: **Sangat Lulus**

> "Agregasi menggabungkan semua rule aktif menggunakan operator MAX. Lalu defuzzifikasi Centroid menghasilkan skor akhir 88.33. Perhatikan rumus COG ditampilkan dengan jelas di sini."

---

# SEGMENT 5 — RANCANGAN IMPLEMENTASI DI LARAVEL (3:30 – 4:20)

## NARASI:

> "Sekarang saya jelaskan rancangan implementasi di Laravel."
>
> "Untuk ERD, bisa dilihat di tab ERD & Flowchart. Tabel fuzzy_results memiliki relasi one-to-many dengan tabel mahasiswa. Kolom: id, mahasiswa_id sebagai foreign key, kehadiran, nilai_tugas, keaktifan_diskusi sebagai input, hasil_fuzzy dan kategori sebagai output."
>
> "Untuk struktur file, semua logika fuzzy terisolasi di FuzzyService.php menggunakan pola Service Layer. Controller hanya mengelola HTTP request, sedangkan perhitungan fuzzy ada di service."
>
> "Alur programnya: user buka form → input data → submit → controller validasi → panggil FuzzyService hitung → fuzzifikasi → evaluasi 27 rule → agregasi → defuzzifikasi → simpan ke database → tampilkan hasil."

## TAMPILAN DI LAYAR:

**[3:30–3:50]** Klik tab **"ERD & Flowchart"**. Tampilkan:
- **ERD**: 2 kartu — MAHASISWA (kiri, biru) dan FUZZY_RESULTS (kanan, hijau) dengan relasi "1 ——*"
- Detail kolom setiap tabel ditampilkan dalam bentuk tabel kecil di dalam kartu

> "Ini ERD-nya. Perhatikan foreign key mahasiswa_id dengan ON DELETE CASCADE."

**[3:50–4:05]** Scroll ke bawah → **Flowchart Alur Program**:
- Kotak-kotak bertingkat dengan ikon dan warna:
  - Buka `/fuzzy/create` → Input data → Submit → Validasi → FuzzyService hitung → 4 langkah fuzzy (fuzzifikasi, rules, agregasi, defuzzifikasi) → Kategorisasi → Simpan ke DB → Redirect ke detail

> "Flowchart menunjukkan alur dari input data hingga menghasilkan output fuzzy. Setiap langkah perhitungan fuzzy dijalankan di dalam FuzzyService."

**[4:05–4:15]** Scroll ke bawah → **Struktur File Laravel**:
- Tampilan code editor dengan syntax highlighting (dark theme):
  - `FuzzyResult.php` — Model
  - `FuzzyService.php` — Logika fuzzy utama
  - `FuzzyController.php` — Controller
  - 4 view blade
  - Migration file
  - Routes

> "Struktur file terorganisir dengan arsitektur Service Layer."

**[4:15–4:20]** Buka file `FuzzyService.php` di VS Code/editor:
- Tunjukkan fungsi `ruleBase()` — array 27 aturan
- Tunjukkan fungsi `hitung()` — alur fuzzifikasi → rules → agregasi → defuzzifikasi

> "Ini adalah FuzzyService, jantung dari sistem fuzzy kita."

---

# SEGMENT 6 — ANALISIS & KESIMPULAN (4:20 – 5:00)

## NARASI:

> "Terakhir, analisis dan kesimpulan."
>
> "**Mengapa Mamdani?** Karena output fuzzy menggunakan fungsi keanggotaan, sehingga bisa diinterpretasikan dalam bahasa manusia seperti 'Lulus' atau 'Sangat Lulus'. Rule IF-THEN-nya intuitif dan meniru cara dosen berpikir. Transparan di setiap langkah perhitungan."
>
> "**Manfaat fuzzy dibandingkan if-else biasa:**
> Pertama, mengatasi ambiguitas batas — dalam if-else, perbedaan 1% bisa mengubah kategori total. Fuzzy memberikan transisi gradual.
> Kedua, menangani ketidakpastian data — fuzzy menggunakan derajat keanggotaan.
> Ketiga, mengkombinasikan 3 input secara seimbang.
> Keempat, menghasilkan skor granular 0-100 untuk peringkatan.
> Kelima, mudah dimodifikasi — cukup ubah tabel rules tanpa ubah kode.
> Keenam, meniru penilaian dosen nyata yang mempertimbangkan banyak faktor dengan nuansa."
>
> "**Kesimpulan:** Logika Fuzzy Mamdani berhasil diimplementasikan di Laravel. Hasil manual 100% sesuai dengan aplikasi. Sistem ini lebih realistis, adil, dan transparan dibandingkan sistem konvensional."

## TAMPILAN DI LAYAR:

**[4:20–4:35]** Klik tab **"Analisis"**. Tampilkan **card "Mengapa Metode Mamdani?"**:
- 4 kartu penjelas: Interpretasi Mudah, Rule Intuitif, Transparansi Penuh, Skor Granular
- Box kuning perbandingan: "Mengapa bukan Tsukamoto?"

> "Alasan pemilihan Mamdani dijelaskan di halaman ini."

**[4:35–4:50]** Scroll ke bawah → **card "Manfaat Fuzzy vs If-Else"**:
- **Tabel perbandingan 6 aspek**: Ambiguitas, Ketidakpastian, Multi-Input, Output, Modifikasi, Penilaian Manusia
- Kolom kiri: If-Else Konvensional | Kolom kanan: Logika Fuzzy

> "Tabel perbandingan ini menunjukkan keunggulan fuzzy secara jelas."

**[4:50–4:55]** Scroll ke bawah → **card "Kesimpulan"**:
- 5 poin kesimpulan dalam list bernomor

> "5 kesimpulan utama dari implementasi ini."

**[4:55–5:00]** Klik tab **"Grafik"** → tampilkan 4 grafik fungsi keanggotaan sebagai penutup. Kemudian overlay teks:

```
TERIMA KASIH
[Nama Lengkap] | NIM: [NIM]
Logika Fuzzy Mamdani — Manajemen Belajar
```

---

# CHECKLIST SEBELUM MEREKAM

## Aplikasi Laravel
- [ ] Bisa dijalankan (`php artisan serve`)
- [ ] Database terisi data mahasiswa (minimal 3)
- [ ] Login akun admin siap
- [ ] Halaman `/fuzzy/info` bisa diakses (5 tab berfungsi)
- [ ] Halaman `/fuzzy/create` bisa input data
- [ ] Grafik Chart.js muncul di tab "Grafik"

## Data untuk Demo Perhitungan
- [ ] Siapkan data: Kehadiran=75, Tugas=80, Diskusi=65 → hasil 88.33 (Sangat Lulus)

## File yang Ditampilkan di Editor
- [ ] `app/Services/FuzzyService.php` — buka di VS Code

## Tools
- [ ] Screen recorder (OBS / Camtasia)
- [ ] Microphone
- [ ] Browser (Chrome/Firefox)
- [ ] VS Code / editor

---

# URUTAN NAVIGASI SAAT MEREKAM

```
[0:00]  Login → Dashboard
[0:10]  Klik "Info Fuzzy" → /fuzzy/info (tab Variabel aktif)
[0:50]  Klik tab "Grafik" → 4 grafik Chart.js
[1:30]  Klik tab "Rules" → tabel 27 aturan
[2:15]  Klik "+ Evaluasi Baru" → /fuzzy/create
[2:25]  Isi form: 75, 80, 65 → Klik "Hitung"
[2:30]  /fuzzy/{id} → card hasil (88.33)
[2:45]  Scroll → card fuzzifikasi
[3:00]  Scroll → card evaluasi rule
[3:15]  Scroll → card agregasi + defuzzifikasi
[3:30]  Klik tab "ERD & Flowchart" → ERD + flowchart
[3:50]  Scroll → flowchart
[4:05]  Scroll → struktur file
[4:15]  Buka VS Code → FuzzyService.php
[4:20]  Kembali ke browser → tab "Analisis"
[4:35]  Scroll → tabel fuzzy vs if-else
[4:50]  Scroll → kesimpulan
[4:55]  Klik tab "Grafik" → tutup
```
