# Tugas 4: Rancangan Implementasi Fuzzy Mamdani di Laravel

## 4.1 Arsitektur Sistem

Sistem ini mengintegrasikan metode **Fuzzy Mamdani** ke dalam **Sistem Informasi Akademik** yang dibangun dengan Laravel 13. Modul fuzzy berfungsi sebagai sistem pakar prediksi kelulusan mahasiswa ("Manajemen Belajar") dengan 3 variabel input dan 1 variabel output.

### Komponen Utama

| Komponen | Fungsi | Lokasi |
|---|---|---|
| **Model** | ORM Eloquent untuk akses database | `app/Models/` |
| **Migration** | Struktur tabel & relasi | `database/migrations/` |
| **Service** | Logika perhitungan Fuzzy Mamdani | `app/Services/FuzzyService.php` |
| **Controller** | HTTP handler (input → proses → output) | `app/Http/Controllers/FuzzyController.php` |
| **View** | Tampilan form, tabel, grafik, detail | `resources/views/fuzzy/` |
| **Route** | Endpoint akses modul fuzzy | `routes/web.php` |

---

## 4.2 ERD (Entity Relationship Diagram)

### 4.2.1 ERD Lengkap (Semua Tabel - Mermaid)

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        datetime email_verified_at
        string password
        string remember_token
        string role "admin|operator|dosen|mahasiswa"
        timestamps
    }

    MAHASISWA {
        bigint id PK
        string nim UK
        string nama
        string tempat_lahir
        date tanggal_lahir
        string jenis_kelamin
        string alamat
        string no_hp
        string email
        string prodi
        string fakultas
        year angkatan
        string agama
        string status
        string nama_ayah
        string nama_ibu
        string role
        bigint user_id FK
        timestamps
    }

    DOSENS {
        bigint id PK
        string nama_dosen
        string nidn UK
        string program_studi
        timestamps
    }

    MATA_KULIAHS {
        bigint id PK
        string kode_matkul UK
        string nama_matkul
        int sks
        int semester
        timestamps
    }

    RUANGANS {
        bigint id PK
        string nama_ruangan
        int kapasitas
        timestamps
    }

    JADWAL_KULIAHS {
        bigint id PK
        bigint mata_kuliah_id FK
        bigint dosen_id FK
        bigint ruangan_id FK
        string hari
        time jam_mulai
        time jam_selesai
        timestamps
    }

    KRS {
        bigint id PK
        bigint mahasiswa_id FK
        bigint jadwal_kuliah_id FK
        string semester
        string tahun_ajaran
        timestamps
    }

    ABSENSIS {
        bigint id PK
        bigint krs_id FK
        date tanggal
        enum status_kehadiran "Hadir|Izin|Sakit|Alpa"
        timestamps
    }

    NILAIS {
        bigint id PK
        bigint krs_id FK
        float tugas
        float uts
        float uas
        float nilai_akhir
        string grade
        timestamps
    }

    HAK_AKSES {
        bigint id PK
        string nama_role
        string deskripsi
        timestamps
    }

    FUZZY_RESULTS {
        bigint id PK
        bigint mahasiswa_id FK
        float kehadiran "Persentase kehadiran 0-100"
        float nilai_tugas "Nilai tugas 0-100"
        float keaktifan_diskusi "Skor diskusi 0-100"
        double hasil_fuzzy "Output defuzzifikasi 0-100"
        string kategori "Tidak Lulus|Perlu Perbaikan|Lulus|Sangat Lulus"
        timestamps
    }

    USERS ||--o| MAHASISWA : "has profile"
    MAHASISWA ||--o{ KRS : "mengambil"
    MAHASISWA ||--o{ FUZZY_RESULTS : "dievaluasi"
    DOSENS ||--o{ JADWAL_KULIAHS : "mengajar"
    MATA_KULIAHS ||--o{ JADWAL_KULIAHS : "dijadwalkan"
    RUANGANS ||--o{ JADWAL_KULIAHS : "digunakan"
    JADWAL_KULIAHS ||--o{ KRS : "didaftarkan"
    KRS ||--o{ ABSENSIS : "memiliki"
    KRS ||--o| NILAIS : "memiliki"
```

### 4.2.2 ERD Fokus Modul Fuzzy (Mermaid)

```mermaid
erDiagram
    MAHASISWA {
        bigint id PK
        string nim UK
        string nama
        string prodi
        string fakultas
        year angkatan
        bigint user_id FK
    }

    FUZZY_RESULTS {
        bigint id PK
        bigint mahasiswa_id FK
        float kehadiran "Input 1: 0-100"
        float nilai_tugas "Input 2: 0-100"
        float keaktifan_diskusi "Input 3: 0-100"
        double hasil_fuzzy "Output defuzzifikasi: 0-100"
        string kategori "Kategori prediksi"
        timestamps
    }

    ABSENSIS {
        bigint id PK
        bigint krs_id FK
        date tanggal
        enum status_kehadiran
    }

    NILAIS {
        bigint id PK
        bigint krs_id FK
        float tugas
        float uts
        float uas
        float nilai_akhir
        string grade
    }

    KRS {
        bigint id PK
        bigint mahasiswa_id FK
        bigint jadwal_kuliah_id FK
    }

    MAHASISWA ||--o{ FUZZY_RESULTS : "hasil evaluasi"
    MAHASISWA ||--o{ KRS : "mengambil"
    KRS ||--o{ ABSENSIS : "absensi"
    KRS ||--o| NILAIS : "nilai"
```

> **Catatan:** Tabel `fuzzy_results` menyimpan hasil perhitungan fuzzy yang terhubung langsung ke tabel `mahasiswa` melalui `mahasiswa_id`. Data input fuzzy (kehadiran, nilai_tugas, keaktifan_diskusi) diinput manual oleh admin/dosen, bukan otomatis dari tabel `absensis`/`nilais`.

### 4.2.3 ERD untuk Draw.io

Untuk mengimpor ke **draw.io**, gunakan format XML berikut atau buat manual dengan referensi struktur di atas. Berikut XML siap import:

```xml
<mxfile host="app.diagrams.net" modified="2026-07-26T00:00:00.000Z" agent="5.0" version="21.0.0">
  <diagram id="erd-fuzzy" name="ERD Fuzzy Mamdani">
    <mxGraphModel dx="1422" dy="762" grid="1" gridSize="10" guides="1" tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" pageWidth="1654" pageHeight="1169" math="0" shadow="0">
      <root>
        <mxCell id="0"/>
        <mxCell id="1" parent="0"/>

        <!-- USERS Table -->
        <mxCell id="users" value="USERS" style="shape=table;startSize=30;container=1;collapsible=1;childLayout=tableLayout;fixedRows=1;rowLines=0;fontStyle=1;align=center;resizeLast=1;fillColor=#dae8fc;strokeColor=#6c8ebf;" vertex="1" parent="1">
          <mxGeometry x="40" y="40" width="260" height="180" as="geometry"/>
        </mxCell>
        <mxCell id="users_row1" value="" style="shape=tableRow;horizontal=0;startSize=0;swimlaneHead=0;swimlaneBody=0;top=0;left=0;bottom=0;right=0;fillColor=none;collapsible=0;dropTarget=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;strokeColor=inherit;" vertex="1" parent="users">
          <mxGeometry y="30" width="260" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="users_row1_id" value="id : BIGINT PK" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=4;spacingRight=4;overflow=hidden;rotatable=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;" vertex="1" parent="users_row1">
          <mxGeometry width="260" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="users_row2" value="" style="shape=tableRow;horizontal=0;startSize=0;swimlaneHead=0;swimlaneBody=0;top=0;left=0;bottom=0;right=0;fillColor=none;collapsible=0;dropTarget=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;strokeColor=inherit;" vertex="1" parent="users">
          <mxGeometry y="60" width="260" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="users_row2_name" value="name : VARCHAR" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=4;spacingRight=4;overflow=hidden;rotatable=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;" vertex="1" parent="users_row2">
          <mxGeometry width="260" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="users_row3" value="" style="shape=tableRow;horizontal=0;startSize=0;swimlaneHead=0;swimlaneBody=0;top=0;left=0;bottom=0;right=0;fillColor=none;collapsible=0;dropTarget=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;strokeColor=inherit;" vertex="1" parent="users">
          <mxGeometry y="90" width="260" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="users_row3_email" value="email : VARCHAR UK" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=4;spacingRight=4;overflow=hidden;rotatable=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;" vertex="1" parent="users_row3">
          <mxGeometry width="260" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="users_row4" value="" style="shape=tableRow;horizontal=0;startSize=0;swimlaneHead=0;swimlaneBody=0;top=0;left=0;bottom=0;right=0;fillColor=none;collapsible=0;dropTarget=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;strokeColor=inherit;" vertex="1" parent="users">
          <mxGeometry y="120" width="260" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="users_row4_password" value="password : VARCHAR" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=4;spacingRight=4;overflow=hidden;rotatable=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;" vertex="1" parent="users_row4">
          <mxGeometry width="260" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="users_row5" value="" style="shape=tableRow;horizontal=0;startSize=0;swimlaneHead=0;swimlaneBody=0;top=0;left=0;bottom=0;right=0;fillColor=none;collapsible=0;dropTarget=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;strokeColor=inherit;" vertex="1" parent="users">
          <mxGeometry y="150" width="260" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="users_row5_role" value="role : VARCHAR" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=4;spacingRight=4;overflow=hidden;rotatable=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;" vertex="1" parent="users_row5">
          <mxGeometry width="260" height="30" as="geometry"/>
        </mxCell>

        <!-- MAHASISWA Table -->
        <mxCell id="mahasiswa" value="MAHASISWA" style="shape=table;startSize=30;container=1;collapsible=1;childLayout=tableLayout;fixedRows=1;rowLines=0;fontStyle=1;align=center;resizeLast=1;fillColor=#d5e8d4;strokeColor=#82b366;" vertex="1" parent="1">
          <mxGeometry x="380" y="40" width="280" height="300" as="geometry"/>
        </mxCell>
        <mxCell id="mhs_row1" value="" style="shape=tableRow;horizontal=0;startSize=0;swimlaneHead=0;swimlaneBody=0;top=0;left=0;bottom=0;right=0;fillColor=none;collapsible=0;dropTarget=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;strokeColor=inherit;" vertex="1" parent="mahasiswa">
          <mxGeometry y="30" width="280" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="mhs_r1" value="id : BIGINT PK" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=4;spacingRight=4;overflow=hidden;rotatable=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;" vertex="1" parent="mhs_row1">
          <mxGeometry width="280" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="mhs_row2" value="" style="shape=tableRow;horizontal=0;startSize=0;swimlaneHead=0;swimlaneBody=0;top=0;left=0;bottom=0;right=0;fillColor=none;collapsible=0;dropTarget=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;strokeColor=inherit;" vertex="1" parent="mahasiswa">
          <mxGeometry y="60" width="280" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="mhs_r2" value="nim : VARCHAR UK" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=4;spacingRight=4;overflow=hidden;rotatable=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;" vertex="1" parent="mhs_row2">
          <mxGeometry width="280" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="mhs_row3" value="" style="shape=tableRow;horizontal=0;startSize=0;swimlaneHead=0;swimlaneBody=0;top=0;left=0;bottom=0;right=0;fillColor=none;collapsible=0;dropTarget=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;strokeColor=inherit;" vertex="1" parent="mahasiswa">
          <mxGeometry y="90" width="280" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="mhs_r3" value="nama : VARCHAR" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=4;spacingRight=4;overflow=hidden;rotatable=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;" vertex="1" parent="mhs_row3">
          <mxGeometry width="280" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="mhs_row4" value="" style="shape=tableRow;horizontal=0;startSize=0;swimlaneHead=0;swimlaneBody=0;top=0;left=0;bottom=0;right=0;fillColor=none;collapsible=0;dropTarget=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;strokeColor=inherit;" vertex="1" parent="mahasiswa">
          <mxGeometry y="120" width="280" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="mhs_r4" value="prodi : VARCHAR" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=4;spacingRight=4;overflow=hidden;rotatable=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;" vertex="1" parent="mhs_row4">
          <mxGeometry width="280" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="mhs_row5" value="" style="shape=tableRow;horizontal=0;startSize=0;swimlaneHead=0;swimlaneBody=0;top=0;left=0;bottom=0;right=0;fillColor=none;collapsible=0;dropTarget=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;strokeColor=inherit;" vertex="1" parent="mahasiswa">
          <mxGeometry y="150" width="280" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="mhs_r5" value="fakultas : VARCHAR" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=4;spacingRight=4;overflow=hidden;rotatable=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;" vertex="1" parent="mhs_row5">
          <mxGeometry width="280" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="mhs_row6" value="" style="shape=tableRow;horizontal=0;startSize=0;swimlaneHead=0;swimlaneBody=0;top=0;left=0;bottom=0;right=0;fillColor=none;collapsible=0;dropTarget=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;strokeColor=inherit;" vertex="1" parent="mahasiswa">
          <mxGeometry y="180" width="280" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="mhs_r6" value="angkatan : YEAR" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=4;spacingRight=4;overflow=hidden;rotatable=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;" vertex="1" parent="mhs_row6">
          <mxGeometry width="280" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="mhs_row7" value="" style="shape=tableRow;horizontal=0;startSize=0;swimlaneHead=0;swimlaneBody=0;top=0;left=0;bottom=0;right=0;fillColor=none;collapsible=0;dropTarget=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;strokeColor=inherit;" vertex="1" parent="mahasiswa">
          <mxGeometry y="210" width="280" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="mhs_r7" value="user_id : BIGINT FK" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=4;spacingRight=4;overflow=hidden;rotatable=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;" vertex="1" parent="mhs_row7">
          <mxGeometry width="280" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="mhs_row8" value="" style="shape=tableRow;horizontal=0;startSize=0;swimlaneHead=0;swimlaneBody=0;top=0;left=0;bottom=0;right=0;fillColor=none;collapsible=0;dropTarget=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;strokeColor=inherit;" vertex="1" parent="mahasiswa">
          <mxGeometry y="240" width="280" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="mhs_r8" value="no_hp : VARCHAR" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=4;spacingRight=4;overflow=hidden;rotatable=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;" vertex="1" parent="mhs_row8">
          <mxGeometry width="280" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="mhs_row9" value="" style="shape=tableRow;horizontal=0;startSize=0;swimlaneHead=0;swimlaneBody=0;top=0;left=0;bottom=0;right=0;fillColor=none;collapsible=0;dropTarget=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;strokeColor=inherit;" vertex="1" parent="mahasiswa">
          <mxGeometry y="270" width="280" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="mhs_r9" value="timestamps" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=4;spacingRight=4;overflow=hidden;rotatable=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;" vertex="1" parent="mhs_row9">
          <mxGeometry width="280" height="30" as="geometry"/>
        </mxCell>

        <!-- FUZZY_RESULTS Table -->
        <mxCell id="fuzzy" value="FUZZY_RESULTS" style="shape=table;startSize=30;container=1;collapsible=1;childLayout=tableLayout;fixedRows=1;rowLines=0;fontStyle=1;align=center;resizeLast=1;fillColor=#fff2cc;strokeColor=#d6b656;" vertex="1" parent="1">
          <mxGeometry x="740" y="40" width="320" height="300" as="geometry"/>
        </mxCell>
        <mxCell id="fz_row1" value="" style="shape=tableRow;horizontal=0;startSize=0;swimlaneHead=0;swimlaneBody=0;top=0;left=0;bottom=0;right=0;fillColor=none;collapsible=0;dropTarget=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;strokeColor=inherit;" vertex="1" parent="fuzzy">
          <mxGeometry y="30" width="320" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="fz_r1" value="id : BIGINT PK" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=4;spacingRight=4;overflow=hidden;rotatable=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;" vertex="1" parent="fz_row1">
          <mxGeometry width="320" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="fz_row2" value="" style="shape=tableRow;horizontal=0;startSize=0;swimlaneHead=0;swimlaneBody=0;top=0;left=0;bottom=0;right=0;fillColor=none;collapsible=0;dropTarget=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;strokeColor=inherit;" vertex="1" parent="fuzzy">
          <mxGeometry y="60" width="320" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="fz_r2" value="mahasiswa_id : BIGINT FK" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=4;spacingRight=4;overflow=hidden;rotatable=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;" vertex="1" parent="fz_row2">
          <mxGeometry width="320" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="fz_row3" value="" style="shape=tableRow;horizontal=0;startSize=0;swimlaneHead=0;swimlaneBody=0;top=0;left=0;bottom=0;right=0;fillColor=none;collapsible=0;dropTarget=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;strokeColor=inherit;" vertex="1" parent="fuzzy">
          <mxGeometry y="90" width="320" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="fz_r3" value="kehadiran : FLOAT (0-100)" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=4;spacingRight=4;overflow=hidden;rotatable=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;" vertex="1" parent="fz_row3">
          <mxGeometry width="320" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="fz_row4" value="" style="shape=tableRow;horizontal=0;startSize=0;swimlaneHead=0;swimlaneBody=0;top=0;left=0;bottom=0;right=0;fillColor=none;collapsible=0;dropTarget=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;strokeColor=inherit;" vertex="1" parent="fuzzy">
          <mxGeometry y="120" width="320" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="fz_r4" value="nilai_tugas : FLOAT (0-100)" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=4;spacingRight=4;overflow=hidden;rotatable=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;" vertex="1" parent="fz_row4">
          <mxGeometry width="320" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="fz_row5" value="" style="shape=tableRow;horizontal=0;startSize=0;swimlaneHead=0;swimlaneBody=0;top=0;left=0;bottom=0;right=0;fillColor=none;collapsible=0;dropTarget=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;strokeColor=inherit;" vertex="1" parent="fuzzy">
          <mxGeometry y="150" width="320" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="fz_r5" value="keaktifan_diskusi : FLOAT (0-100)" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=4;spacingRight=4;overflow=hidden;rotatable=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;" vertex="1" parent="fz_row5">
          <mxGeometry width="320" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="fz_row6" value="" style="shape=tableRow;horizontal=0;startSize=0;swimlaneHead=0;swimlaneBody=0;top=0;left=0;bottom=0;right=0;fillColor=none;collapsible=0;dropTarget=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;strokeColor=inherit;" vertex="1" parent="fuzzy">
          <mxGeometry y="180" width="320" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="fz_r6" value="hasil_fuzzy : DOUBLE (0-100)" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=4;spacingRight=4;overflow=hidden;rotatable=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;" vertex="1" parent="fz_row6">
          <mxGeometry width="320" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="fz_row7" value="" style="shape=tableRow;horizontal=0;startSize=0;swimlaneHead=0;swimlaneBody=0;top=0;left=0;bottom=0;right=0;fillColor=none;collapsible=0;dropTarget=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;strokeColor=inherit;" vertex="1" parent="fuzzy">
          <mxGeometry y="210" width="320" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="fz_r7" value="kategori : VARCHAR" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=4;spacingRight=4;overflow=hidden;rotatable=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;" vertex="1" parent="fz_row7">
          <mxGeometry width="320" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="fz_row8" value="" style="shape=tableRow;horizontal=0;startSize=0;swimlaneHead=0;swimlaneBody=0;top=0;left=0;bottom=0;right=0;fillColor=none;collapsible=0;dropTarget=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;strokeColor=inherit;" vertex="1" parent="fuzzy">
          <mxGeometry y="240" width="320" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="fz_r8" value="created_at / updated_at" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=4;spacingRight=4;overflow=hidden;rotatable=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;" vertex="1" parent="fz_row8">
          <mxGeometry width="320" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="fz_row9" value="" style="shape=tableRow;horizontal=0;startSize=0;swimlaneHead=0;swimlaneBody=0;top=0;left=0;bottom=0;right=0;fillColor=none;collapsible=0;dropTarget=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;strokeColor=inherit;" vertex="1" parent="fuzzy">
          <mxGeometry y="270" width="320" height="30" as="geometry"/>
        </mxCell>
        <mxCell id="fz_r9" value="timestamps" style="text;strokeColor=none;fillColor=none;align=left;verticalAlign=top;spacingLeft=4;spacingRight=4;overflow=hidden;rotatable=0;points=[[0,0.5],[1,0.5]];portConstraint=eastwest;fontSize=12;" vertex="1" parent="fz_row9">
          <mxGeometry width="320" height="30" as="geometry"/>
        </mxCell>

        <!-- Relationships -->
        <mxCell id="rel1" value="" style="endArrow=ERmany;endFill=0;startArrow=ERone;startFill=0;html=1;exitX=1;exitY=0.5;exitDx=0;exitDy=0;entryX=0;entryY=0.5;entryDx=0;entryDy=0;strokeWidth=2;" edge="1" parent="1" source="users" target="mahasiswa">
          <mxGeometry relative="1" as="geometry"/>
        </mxCell>
        <mxCell id="rel1_label" value="1 : 1" style="edgeLabel;html=1;align=center;verticalAlign=middle;resizable=0;points=[];fontSize=11;" vertex="1" connectable="0" parent="rel1">
          <mxGeometry x="-0.1" relative="1" as="geometry"><mxPoint as="offset"/></mxGeometry>
        </mxCell>
        <mxCell id="rel2" value="" style="endArrow=ERmany;endFill=0;startArrow=ERone;startFill=0;html=1;exitX=1;exitY=0.5;exitDx=0;exitDy=0;entryX=0;entryY=0.5;entryDx=0;entryDy=0;strokeWidth=2;" edge="1" parent="1" source="mahasiswa" target="fuzzy">
          <mxGeometry relative="1" as="geometry"/>
        </mxCell>
        <mxCell id="rel2_label" value="1 : N" style="edgeLabel;html=1;align=center;verticalAlign=middle;resizable=0;points=[];fontSize=11;" vertex="1" connectable="0" parent="rel2">
          <mxGeometry x="-0.1" relative="1" as="geometry"><mxPoint as="offset"/></mxGeometry>
        </mxCell>

      </root>
    </mxGraphModel>
  </diagram>
</mxfile>
```

> **Cara import ke draw.io:** Buka draw.io (app.diagrams.net) → File → Import from → Device → pilih file XML di atas → save as `.drawio`.

---

## 4.3 Rancangan Struktur Laravel

### 4.3.1 Tabel `fuzzy_results` (Migration)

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

**Deskripsi Kolom:**

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint (PK) | Auto-increment primary key |
| `mahasiswa_id` | bigint (FK) | Relasi ke tabel `mahasiswa` (ON DELETE CASCADE) |
| `kehadiran` | float | Input fuzzy 1: persentase kehadiran (0-100) |
| `nilai_tugas` | float | Input fuzzy 2: nilai tugas (0-100) |
| `keaktifan_diskusi` | float | Input fuzzy 3: skor keaktifan diskusi (0-100) |
| `hasil_fuzzy` | double | Output defuzzifikasi metode COG (0-100) |
| `kategori` | varchar | Kategori prediksi: Tidak Lulus, Perlu Perbaikan, Lulus, Sangat Lulus |
| `created_at` | timestamp | Waktu data dibuat |
| `updated_at` | timestamp | Waktu data terakhir diubah |

### 4.3.2 Model

#### `FuzzyResult.php`

```php
// app/Models/FuzzyResult.php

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

    // Relasi: FuzzyResult milik Mahasiswa
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }
}
```

#### Relasi Model yang Sudah Ada

```
┌─────────────────────────────────────────────────────────────────┐
│                    MODEL RELATIONSHIPS                          │
├─────────────────────────────────────────────────────────────────┤
│                                                                 │
│  User 1────1 Mahasiswa 1────* FuzzyResult                      │
│                │                                                │
│                ├────* Krs                                       │
│                │      │                                         │
│                │      ├──* Absensi                              │
│                │      │                                         │
│                │      └──1 Nilai                                │
│                │                                                │
│                └────(user_id FK → users.id)                     │
│                                                                 │
│  Dosen 1────* JadwalKuliah                                     │
│  MataKuliah 1────* JadwalKuliah                                │
│  Ruangan 1────* JadwalKuliah                                   │
│  JadwalKuliah 1────* Krs                                       │
│                                                                 │
└─────────────────────────────────────────────────────────────────┘
```

### 4.3.3 Service (Logika Fuzzy Mamdani)

```php
// app/Services/FuzzyService.php

namespace App\Services;

class FuzzyService
{
    /*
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

    // Fungsi Keanggotaan Dasar:
    // - linearTurun($x, $a, $b)   → Fungsi trapesium kiri
    // - segitiga($x, $a, $b, $c)  → Fungsi segitiga
    // - linearNaik($x, $a, $b)    → Fungsi trapesium kanan

    // Tahapan Proses:
    // 1. fuzzifikasiKehadiran($x)        → derajat keanggotaan input 1
    // 2. fuzzifikasiNilaiTugas($x)       → derajat keanggotaan input 2
    // 3. fuzzifikasiKeaktifanDiskusi($x)  → derajat keanggotaan input 3
    // 4. ruleBase()                       → 27 aturan IF-THEN
    // 5. hitung($k, $t, $d)              → inference pipeline utama
    // 6. agregasi($firingStrengths)       → MAX per himpunan output
    // 7. defuzzifikasi($aggregated)       → COG = Σ(μ×y) / Σ(μ)
    // 8. tentukanKategori($nilai)         → threshold kategori
}
```

**Ringkasan Fungsi Keanggotaan:**

| Variabel | Himpunan | Tipe | Parameter |
|---|---|---|---|
| Kehadiran | Rendah | linearTurun | a=20, b=60 |
| Kehadiran | Sedang | segitiga | a=20, b=50, c=80 |
| Kehadiran | Tinggi | linearNaik | a=40, b=70 |
| Nilai Tugas | Rendah | linearTurun | a=30, b=70 |
| Nilai Tugas | Sedang | segitiga | a=30, b=55, c=90 |
| Nilai Tugas | Tinggi | linearNaik | a=50, b=75 |
| Keaktifan | Rendah | linearTurun | a=15, b=55 |
| Keaktifan | Sedang | segitiga | a=15, b=50, c=85 |
| Keaktifan | Tinggi | linearNaik | a=50, b=75 |
| **Output** | Tidak Lulus | linearTurun | a=20, b=50 |
| **Output** | Perlu Perbaikan | segitiga | a=20, b=45, c=80 |
| **Output** | Lulus | segitiga | a=50, b=70, c=100 |
| **Output** | Sangat Lulus | linearNaik | a=70, b=90 |

**Titik Tengah Output (untuk COG):**

| Himpunan | Titik Tengah (y) |
|---|---|
| Tidak Lulus | 25 |
| Perlu Perbaikan | 50 |
| Lulus | 75 |
| Sangat Lulus | 95 |

**Threshold Kategori:**

| Range Skor | Kategori |
|---|---|
| 0 - 34.99 | Tidak Lulus |
| 35 - 54.99 | Perlu Perbaikan |
| 55 - 79.99 | Lulus |
| 80 - 100 | Sangat Lulus |

### 4.3.4 Controller

```php
// app/Http/Controllers/FuzzyController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\FuzzyResult;
use App\Services\FuzzyService;

class FuzzyController extends Controller
{
    private FuzzyService $fuzzyService;

    public function __construct(FuzzyService $fuzzyService)
    {
        $this->fuzzyService = $fuzzyService;
    }

    // GET /fuzzy
    // - Dashboard: ringkasan statistik, grafik Chart.js, tabel data
    // - Role-based: mahasiswa hanya lihat data sendiri
    public function index() { ... }

    // GET /fuzzy/create
    // - Form input: pilih mahasiswa + 3 variabel input
    // - Hanya admin, operator, dosen
    public function create() { ... }

    // POST /fuzzy
    // - Validasi input
    // - Panggil FuzzyService->hitung()
    // - Simpan hasil ke fuzzy_results
    // - Redirect ke halaman detail
    public function store(Request $request) { ... }

    // GET /fuzzy/{id}
    // - Detail langkah perhitungan fuzzy:
    //   1. Fuzzifikasi (derajat keanggotaan)
    //   2. Rule evaluation (27 rules)
    //   3. Agregasi & Defuzzifikasi (COG)
    public function showDetail($id) { ... }

    // DELETE /fuzzy/{id}
    // - Hapus data fuzzy (hanya admin, operator)
    public function destroy($id) { ... }
}
```

### 4.3.5 Routes

```php
// routes/web.php (modul fuzzy)

Route::middleware('auth')->group(function () {
    // ... resource routes lainnya ...

    // Modul Fuzzy Mamdani
    Route::get('fuzzy', [FuzzyController::class, 'index'])
         ->name('fuzzy.index');

    Route::get('fuzzy/create', [FuzzyController::class, 'create'])
         ->name('fuzzy.create');

    Route::post('fuzzy', [FuzzyController::class, 'store'])
         ->name('fuzzy.store');

    Route::get('fuzzy/{id}', [FuzzyController::class, 'showDetail'])
         ->name('fuzzy.show-detail');

    Route::delete('fuzzy/{id}', [FuzzyController::class, 'destroy'])
         ->name('fuzzy.destroy');
});
```

### 4.3.6 Views

| View | Route | Fungsi |
|---|---|---|
| `fuzzy/index.blade.php` | `GET /fuzzy` | Dashboard grafik + tabel data fuzzy |
| `fuzzy/create.blade.php` | `GET /fuzzy/create` | Form input data fuzzy |
| `fuzzy/show.blade.php` | `GET /fuzzy/{id}` | Detail langkah perhitungan |

**Layout:** Semua view mewarisi `layouts/app.blade.php` (Bootstrap 5.3.3 + navbar role-based).

**Komponen View:**

```
fuzzy/index.blade.php
├── Ringkasan Statistik (4 cards)
│   ├── Total Evaluasi
│   ├── Rata-rata Skor Fuzzy
│   ├── Lulus + Sangat Lulus
│   └── Tidak Lulus
├── Grafik (Chart.js 4.4.4)
│   ├── Bar Chart: Skor Fuzzy per Mahasiswa
│   ├── Doughnut Chart: Distribusi Kategori
│   ├── Radar Chart: Rata-rata Input
│   └── Stacked Bar: Input per Mahasiswa
└── Tabel Data (NIM, Nama, Input, Skor, Kategori, Aksi)

fuzzy/create.blade.php
├── Select: Mahasiswa (NIM - Nama)
├── Input: Kehadiran (0-100)
├── Input: Nilai Tugas (0-100)
├── Input: Keaktifan Diskusi (0-100)
└── Info Box: Variabel Output + Badge Kategori

fuzzy/show.blade.php
├── Card 1: Data Mahasiswa & Input
├── Card 2: Hasil Output (Skor + Badge)
├── Card 3: Fuzzifikasi (3 progress bars per variabel)
├── Card 4: Rule Evaluation (tabel 27 rules, highlight aktif)
└── Card 5: Agregasi & Defuzzifikasi (rumus COG)
```

---

## 4.4 Flowchart Alur Program (Mermaid)

### 4.4.1 Flowchart Utama: Input Data hingga Output Fuzzy

```mermaid
flowchart TD
    Start([Mulai]) --> Login[Login ke Sistem]
    Login --> Auth{Autentikasi}

    Auth -->|Gagal| Login
    Auth -->|Berhasil| Dashboard[Dashboard]

    Dashboard --> Role{Cek Role User}

    Role -->|admin/operator/dosen| FormInput[Buka Form Input Fuzzy]
    Role -->|mahasiswa| LihatData[Lihat Data Fuzzy Sendiri]

    FormInput --> SelectMhs[Pilih Mahasiswa dari Dropdown]
    SelectMhs --> InputKehadiran[Input Kehadiran 0-100]
    InputKehadiran --> InputTugas[Input Nilai Tugas 0-100]
    InputTugas --> InputDiskusi[Input Keaktifan Diskusi 0-100]
    InputDiskusi --> Submit[Submit / Hitung Fuzzy]

    Submit --> Validasi{Validasi Input}

    Validasi -->|Invalid| ErrorMsg[Tampilkan Pesan Error]
    ErrorMsg --> FormInput

    Validasi -->|Valid| FuzzyProcess[Proses Fuzzy Mamdani]

    FuzzyProcess --> Fuzzifikasi[Fuzzifikasi 3 Variabel Input]
    Fuzzifikasi --> RuleEval[Evaluasi 27 Rule IF-THEN]
    RuleEval --> Agregasi[Agregasi Output MAX per Himpunan]
    Agregasi --> Defuzzifikasi[Defuzzifikasi Centroid COG]
    Defuzzifikasi --> HitungKategori[Tentukan Kategori]

    HitungKategori --> SimpanDB[Simpan ke Tabel fuzzy_results]
    SimpanDB --> RedirectDetail[Redirect ke Halaman Detail]

    RedirectDetail --> TampilDetail[Tampilkan Detail Perhitungan]
    TampilDetail --> FuzzifikasiDetail[1. Tabel Derajat Keanggotaan]
    FuzzifikasiDetail --> RuleDetail[2. Tabel 27 Rules + α-cut]
    RuleDetail --> AgregasiDetail[3. Tabel Agregasi + Rumus COG]
    AgregasiDetail --> HasilAkhir[4. Skor + Kategori Akhir]

    LihatData --> TabelData[Tabel Data Fuzzy + Grafik]

    HasilAkhir --> End([Selesai])
    TabelData --> End

    style Start fill:#198754,color:#fff
    style End fill:#dc3545,color:#fff
    style FuzzyProcess fill:#0d6efd,color:#fff
    style Fuzzifikasi fill:#0dcaf0,color:#000
    style RuleEval fill:#ffc107,color:#000
    style Agregasi fill:#ffc107,color:#000
    style Defuzzifikasi fill:#198754,color:#fff
    style SimpanDB fill:#6f42c1,color:#fff
```

### 4.4.2 Flowchart Detail: Proses Fuzzy Mamdani

```mermaid
flowchart TD
    Input([Input: K, T, D]) --> Clamp[Clamp input ke range 0-100]

    Clamp --> FuzzK[Fuzzifikasi Kehadiran]
    Clamp --> FuzzT[Fuzzifikasi Nilai Tugas]
    Clamp --> FuzzD[Fuzzifikasi Keaktifan Diskusi]

    FuzzK --> K_R{μ Kehadiran}
    FuzzK --> K_S{μ Kehadiran}
    FuzzK --> K_T{μ Kehadiran}
    K_R[/Rendah/] --> Combine
    K_S[/Sedang/] --> Combine
    K_T[/Tinggi/] --> Combine

    FuzzT --> T_R{μ Tugas}
    FuzzT --> T_S{μ Tugas}
    FuzzT --> T_T{μ Tugas}
    T_R[/Rendah/] --> Combine
    T_S[/Sedang/] --> Combine
    T_T[/Tinggi/] --> Combine

    FuzzD --> D_R{μ Diskusi}
    FuzzD --> D_S{μ Diskusi}
    FuzzD --> D_T{μ Diskusi}
    D_R[/Rendah/] --> Combine
    D_S[/Sedang/] --> Combine
    D_T[/Tinggi/] --> Combine

    Combine[Gabungkan 27 Kombinasi] --> MinOp[Minimum dari 3 μ]

    MinOp --> R1[R1: IF K=R AND T=R AND D=R THEN TL]
    MinOp --> R2[R2: IF K=R AND T=R AND D=S THEN TL]
    MinOp --> R3[... s/d R27]

    R1 --> OutTL{Output: Tidak Lulus}
    R2 --> OutTL
    R3 --> OutTL

    MinOp --> OutPP{Output: Perlu Perbaikan}
    MinOp --> OutL{Output: Lulus}
    MinOp --> OutSL{Output: Sangat Lulus}

    OutTL --> MAX[MAX per Himpunan Output]
    OutPP --> MAX
    OutL --> MAX
    OutSL --> MAX

    MAX --> COG1[Numerator: Σ μ × y_i]
    MAX --> COG2[Denominator: Σ μ]

    COG1 --> HitungCOG[COG = Numerator / Denominator]
    COG2 --> HitungCOG

    HitungCOG --> Kategori{Tentukan Kategori}
    Kategori -->|"< 35"| TL([Tidak Lulus])
    Kategori -->|"35-54.99"| PP([Perlu Perbaikan])
    Kategori -->|"55-79.99"| L([Lulus])
    Kategori -->|">= 80"| SL([Sangat Lulus])

    style Input fill:#0d6efd,color:#fff
    style HitungCOG fill:#198754,color:#fff
    style TL fill:#dc3545,color:#fff
    style PP fill:#ffc107,color:#000
    style L fill:#0d6efd,color:#fff
    style SL fill:#198754,color:#fff
```

### 4.4.3 Flowchart Interaksi User-System

```mermaid
sequenceDiagram
    actor User as User (Admin/Dosen)
    participant View as Blade View
    participant Route as Laravel Route
    participant Ctrl as FuzzyController
    participant Service as FuzzyService
    participant DB as Database

    User->>View: Buka /fuzzy/create
    View->>Route: GET /fuzzy/create
    Route->>Ctrl: create()
    Ctrl->>DB: Mahasiswa::all()
    DB-->>Ctrl: List mahasiswa
    Ctrl-->>View: Return create.blade.php

    User->>View: Pilih mahasiswa + input 3 variabel
    User->>View: Klik "Hitung Fuzzy"
    View->>Route: POST /fuzzy
    Route->>Ctrl: store(Request)

    Ctrl->>Ctrl: Validasi input (required, numeric, 0-100)
    Ctrl->>Service: hitung(kehadiran, tugas, diskusi)

    Note over Service: Fuzzifikasi 3 variabel
    Note over Service: Evaluasi 27 rules
    Note over Service: Agregasi (MAX)
    Note over Service: Defuzzifikasi (COG)
    Note over Service: Tentukan kategori

    Service-->>Ctrl: Return array hasil

    Ctrl->>DB: FuzzyResult::create(data)
    DB-->>Ctrl: Record saved

    Ctrl-->>View: Redirect ke /fuzzy/{id}
    View->>Route: GET /fuzzy/{id}
    Route->>Ctrl: showDetail(id)
    Ctrl->>DB: FuzzyResult::find(id)
    DB-->>Ctrl: Data result
    Ctrl->>Service: hitung(k, t, d) [recalculate]
    Service-->>Ctrl: Full calculation
    Ctrl-->>View: Return show.blade.php

    View-->>User: Tampilkan detail perhitungan
```

---

## 4.5 Ringkasan Arsitektur Sistem

```
┌──────────────────────────────────────────────────────────────┐
│                      LAYER VIEW (Blade)                       │
│  ┌──────────┐  ┌──────────────┐  ┌──────────────────────┐   │
│  │ index    │  │   create     │  │      show             │   │
│  │ .blade   │  │   .blade     │  │    .blade             │   │
│  └────┬─────┘  └──────┬───────┘  └──────────┬───────────┘   │
│       │               │                     │                │
├───────┴───────────────┴─────────────────────┴────────────────┤
│                    LAYER CONTROLLER                           │
│              ┌─────────────────────────┐                     │
│              │    FuzzyController      │                     │
│              │  index/create/store/    │                     │
│              │  showDetail/destroy     │                     │
│              └────────┬────────────────┘                     │
│                       │                                      │
├───────────────────────┴──────────────────────────────────────┤
│                    LAYER SERVICE                              │
│              ┌─────────────────────────┐                     │
│              │     FuzzyService        │                     │
│              │  - fuzzifikasiKehadiran │                     │
│              │  - fuzzifikasiNilaiTugas│                     │
│              │  - fuzzifikasiKeaktifan │                     │
│              │  - ruleBase (27 rules)  │                     │
│              │  - agregasi (MAX)       │                     │
│              │  - defuzzifikasi (COG)  │                     │
│              │  - tentukanKategori     │                     │
│              └────────┬────────────────┘                     │
│                       │                                      │
├───────────────────────┴──────────────────────────────────────┤
│                    LAYER MODEL (Eloquent ORM)                 │
│              ┌─────────────────────────┐                     │
│              │  FuzzyResult            │                     │
│              │  belongsTo(Mahasiswa)   │                     │
│              └────────┬────────────────┘                     │
│                       │                                      │
├───────────────────────┴──────────────────────────────────────┤
│                    LAYER DATABASE (SQLite)                     │
│  ┌─────────────┐  ┌──────────────┐  ┌──────────────────┐   │
│  │  mahasiswa   │  │fuzzy_results │  │  (tabel lain:    │   │
│  │  (master)    │←─│(tabel fuzzy) │  │  krs, absensi,   │   │
│  │             │  │              │  │  nilai, dll)      │   │
│  └─────────────┘  └──────────────┘  └──────────────────┘   │
└──────────────────────────────────────────────────────────────┘
```

---

## 4.6 Rule Base Mamdani (27 Rules)

| # | Kehadiran | Nilai Tugas | Keaktifan | → Output |
|---|---|---|---|---|
| 1 | Rendah | Rendah | Rendah | **Tidak Lulus** |
| 2 | Rendah | Rendah | Sedang | **Tidak Lulus** |
| 3 | Rendah | Sedang | Rendah | **Tidak Lulus** |
| 4 | Sedang | Rendah | Rendah | **Tidak Lulus** |
| 5 | Rendah | Sedang | Sedang | **Perlu Perbaikan** |
| 6 | Sedang | Rendah | Sedang | **Perlu Perbaikan** |
| 7 | Sedang | Sedang | Rendah | **Perlu Perbaikan** |
| 8 | Sedang | Sedang | Sedang | **Perlu Perbaikan** |
| 9 | Rendah | Rendah | Tinggi | **Perlu Perbaikan** |
| 10 | Rendah | Tinggi | Rendah | **Perlu Perbaikan** |
| 11 | Tinggi | Rendah | Rendah | **Perlu Perbaikan** |
| 12 | Rendah | Sedang | Tinggi | **Perlu Perbaikan** |
| 13 | Rendah | Tinggi | Sedang | **Perlu Perbaikan** |
| 14 | Sedang | Rendah | Tinggi | **Perlu Perbaikan** |
| 15 | Sedang | Tinggi | Rendah | **Perlu Perbaikan** |
| 16 | Tinggi | Rendah | Sedang | **Perlu Perbaikan** |
| 17 | Tinggi | Sedang | Rendah | **Perlu Perbaikan** |
| 18 | Sedang | Sedang | Tinggi | **Lulus** |
| 19 | Sedang | Tinggi | Sedang | **Lulus** |
| 20 | Tinggi | Sedang | Sedang | **Lulus** |
| 21 | Rendah | Tinggi | Tinggi | **Lulus** |
| 22 | Tinggi | Rendah | Tinggi | **Lulus** |
| 23 | Tinggi | Tinggi | Rendah | **Lulus** |
| 24 | Tinggi | Tinggi | Tinggi | **Sangat Lulus** |
| 25 | Sedang | Tinggi | Tinggi | **Sangat Lulus** |
| 26 | Tinggi | Sedang | Tinggi | **Sangat Lulus** |
| 27 | Tinggi | Tinggi | Sedang | **Sangat Lulus** |

---

## 4.7 Contoh Hitung

**Input:** Kehadiran = 80, Nilai Tugas = 75, Keaktifan = 70

**Fuzzifikasi:**
- Kehadiran 80: Rendah=0, Sedang=0, **Tinggi=1.0**
- Nilai Tugas 75: Rendah=0, Sedang=0.571, **Tinggi=1.0**
- Keaktifan 70: Rendah=0, Sedang=0.429, **Tinggi=0.8**

**Rule Aktif (strength > 0):**
- R24: Tinggi & Tinggi & Tinggi → Sangat Lulus, α=min(1,1,0.8)=0.8
- R25: Sedang & Tinggi & Tinggi → Sangat Lulus, α=min(0,1,0.8)=0
- R26: Tinggi & Sedang & Tinggi → Sangat Lulus, α=min(1,0.571,0.8)=0.571
- R27: Tinggi & Tinggi & Sedang → Sangat Lulus, α=min(1,1,0.429)=0.429

**Agregasi:**
- Sangat Lulus: max(0.8, 0, 0.571, 0.429) = 0.8
- Lulus: 0, Perlu: 0, Tidak Lulus: 0

**COG:**
= (0.8 × 95) / 0.8 = **95.00**

**Kategori:** 95 >= 80 → **Sangat Lulus**
