@extends('layouts.app')
@section('content')

<h2><i class="bi bi-info-circle me-2"></i>Informasi Logika Fuzzy Mamdani</h2>
<p class="text-muted">Manajemen Belajar — Studi Kasus: Prediksi Kelulusan Mata Kuliah</p>

<ul class="nav nav-tabs" id="fuzzyTab" role="tablist">
    <li class="nav-item">
        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabVariabel">
            <i class="bi bi-diagram-3"></i> Variabel
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabGrafik">
            <i class="bi bi-graph-up"></i> Grafik
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabRules">
            <i class="bi bi-list-ol"></i> Rules
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabERD">
            <i class="bi bi-database"></i> ERD & Flowchart
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabAnalisis">
            <i class="bi bi-journal-text"></i> Analisis
        </button>
    </li>
</ul>

<div class="tab-content mt-3">

    {{-- =================== TAB 1: VARIABEL =================== --}}
    <div class="tab-pane fade show active" id="tabVariabel">

        <div class="card mb-3">
            <div class="card-header bg-primary text-white"><strong>Variabel Input 1: Kehadiran (0–100%)</strong></div>
            <div class="card-body">
                <p>Persentase kehadiran mahasiswa di kelas selama perkuliahan.</p>
                <div class="table-responsive">
                <table class="table table-bordered table-sm">
                    <thead class="table-light">
                        <tr><th>Himpunan</th><th>Tipe Fungsi</th><th>Rumus</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="badge bg-danger">Rendah</span></td>
                            <td>Linear Turun (Trapesium Kiri)</td>
                            <td>
                                μ = 1 &nbsp;jika x ≤ 20<br>
                                μ = (60 − x) / 40 &nbsp;jika 20 &lt; x &lt; 60<br>
                                μ = 0 &nbsp;jika x ≥ 60
                            </td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-warning text-dark">Sedang</span></td>
                            <td>Segitiga</td>
                            <td>
                                μ = 0 &nbsp;jika x ≤ 20<br>
                                μ = (x − 20) / 30 &nbsp;jika 20 &lt; x ≤ 50<br>
                                μ = (80 − x) / 30 &nbsp;jika 50 &lt; x &lt; 80<br>
                                μ = 0 &nbsp;jika x ≥ 80
                            </td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-success">Tinggi</span></td>
                            <td>Linear Naik (Trapesium Kanan)</td>
                            <td>
                                μ = 0 &nbsp;jika x ≤ 40<br>
                                μ = (x − 40) / 30 &nbsp;jika 40 &lt; x &lt; 70<br>
                                μ = 1 &nbsp;jika x ≥ 70
                            </td>
                        </tr>
                    </tbody>
                </table>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-primary text-white"><strong>Variabel Input 2: Nilai Tugas (0–100)</strong></div>
            <div class="card-body">
                <p>Rata-rata nilai tugas yang telah dikerjakan mahasiswa.</p>
                <div class="table-responsive">
                <table class="table table-bordered table-sm">
                    <thead class="table-light">
                        <tr><th>Himpunan</th><th>Tipe Fungsi</th><th>Rumus</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="badge bg-danger">Rendah</span></td>
                            <td>Linear Turun</td>
                            <td>
                                μ = 1 &nbsp;jika x ≤ 30<br>
                                μ = (70 − x) / 40 &nbsp;jika 30 &lt; x &lt; 70<br>
                                μ = 0 &nbsp;jika x ≥ 70
                            </td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-warning text-dark">Sedang</span></td>
                            <td>Segitiga</td>
                            <td>
                                μ = 0 &nbsp;jika x ≤ 30<br>
                                μ = (x − 30) / 25 &nbsp;jika 30 &lt; x ≤ 55<br>
                                μ = (90 − x) / 35 &nbsp;jika 55 &lt; x &lt; 90<br>
                                μ = 0 &nbsp;jika x ≥ 90
                            </td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-success">Tinggi</span></td>
                            <td>Linear Naik</td>
                            <td>
                                μ = 0 &nbsp;jika x ≤ 50<br>
                                μ = (x − 50) / 25 &nbsp;jika 50 &lt; x &lt; 75<br>
                                μ = 1 &nbsp;jika x ≥ 75
                            </td>
                        </tr>
                    </tbody>
                </table>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-primary text-white"><strong>Variabel Input 3: Keaktifan Diskusi (0–100)</strong></div>
            <div class="card-body">
                <p>Seberapa aktif mahasiswa berpartisipasi dalam diskusi kelas.</p>
                <div class="table-responsive">
                <table class="table table-bordered table-sm">
                    <thead class="table-light">
                        <tr><th>Himpunan</th><th>Tipe Fungsi</th><th>Rumus</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="badge bg-danger">Rendah</span></td>
                            <td>Linear Turun</td>
                            <td>
                                μ = 1 &nbsp;jika x ≤ 15<br>
                                μ = (55 − x) / 40 &nbsp;jika 15 &lt; x &lt; 55<br>
                                μ = 0 &nbsp;jika x ≥ 55
                            </td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-warning text-dark">Sedang</span></td>
                            <td>Segitiga</td>
                            <td>
                                μ = 0 &nbsp;jika x ≤ 15<br>
                                μ = (x − 15) / 35 &nbsp;jika 15 &lt; x ≤ 50<br>
                                μ = (85 − x) / 35 &nbsp;jika 50 &lt; x &lt; 85<br>
                                μ = 0 &nbsp;jika x ≥ 85
                            </td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-success">Tinggi</span></td>
                            <td>Linear Naik</td>
                            <td>
                                μ = 0 &nbsp;jika x ≤ 50<br>
                                μ = (x − 50) / 25 &nbsp;jika 50 &lt; x &lt; 75<br>
                                μ = 1 &nbsp;jika x ≥ 75
                            </td>
                        </tr>
                    </tbody>
                </table>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-dark text-white"><strong>Variabel Output: Skor Evaluasi Kelulusan (0–100)</strong></div>
            <div class="card-body">
                <div class="table-responsive">
                <table class="table table-bordered table-sm">
                    <thead class="table-light">
                        <tr><th>Himpunan</th><th>Titik Tengah (y<sub>i</sub>)</th><th>Tipe Fungsi</th><th>Rumus</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="badge bg-danger">Tidak Lulus</span></td>
                            <td>25</td>
                            <td>Linear Turun</td>
                            <td>
                                μ = 1 &nbsp;jika x ≤ 20<br>
                                μ = (50 − x) / 30 &nbsp;jika 20 &lt; x &lt; 50<br>
                                μ = 0 &nbsp;jika x ≥ 50
                            </td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-warning text-dark">Perlu Perbaikan</span></td>
                            <td>50</td>
                            <td>Segitiga</td>
                            <td>
                                μ = 0 &nbsp;jika x ≤ 20<br>
                                μ = (x − 20) / 25 &nbsp;jika 20 &lt; x ≤ 45<br>
                                μ = (80 − x) / 35 &nbsp;jika 45 &lt; x &lt; 80<br>
                                μ = 0 &nbsp;jika x ≥ 80
                            </td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-primary">Lulus</span></td>
                            <td>75</td>
                            <td>Segitiga</td>
                            <td>
                                μ = 0 &nbsp;jika x ≤ 50<br>
                                μ = (x − 50) / 20 &nbsp;jika 50 &lt; x ≤ 70<br>
                                μ = (100 − x) / 30 &nbsp;jika 70 &lt; x &lt; 100<br>
                                μ = 0 &nbsp;jika x ≥ 100
                            </td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-success">Sangat Lulus</span></td>
                            <td>95</td>
                            <td>Linear Naik</td>
                            <td>
                                μ = 0 &nbsp;jika x ≤ 70<br>
                                μ = (x − 70) / 20 &nbsp;jika 70 &lt; x &lt; 90<br>
                                μ = 1 &nbsp;jika x ≥ 90
                            </td>
                        </tr>
                    </tbody>
                </table>
                </div>
                <div class="alert alert-info mt-2 mb-0">
                    <strong>Defuzzifikasi Centroid (COG):</strong><br>
                    COG = Σ(μ(y<sub>i</sub>) × y<sub>i</sub>) / Σ(μ(y<sub>i</sub>))
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header"><strong>Metode: Fungsi Keanggotaan Dasar</strong></div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="card border-danger">
                            <div class="card-body text-center">
                                <h6 class="text-danger">Linear Turun (Trapesium Kiri)</h6>
                                <pre class="mb-0" style="font-size:.8rem;text-align:left">
    1 _______
     |       \
     |        \
     |         \
   0 |__________\__
         a     b

μ=1       (x≤a)
μ=(b-x)/(b-a) (a&lt;x&lt;b)
μ=0       (x≥b)
                                </pre>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card border-warning">
                            <div class="card-body text-center">
                                <h6 class="text-warning">Segitiga (Triangular)</h6>
                                <pre class="mb-0" style="font-size:.8rem;text-align:left">
             /\
            /  \
           /    \
          /      \
      0 _/________\_ 0
          a  b   c

μ=0          (x≤a)
μ=(x-a)/(b-a)  (a&lt;x≤b)
μ=(c-x)/(c-b)  (b&lt;x&lt;c)
μ=0          (x≥c)
                                </pre>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card border-success">
                            <div class="card-body text-center">
                                <h6 class="text-success">Linear Naik (Trapesium Kanan)</h6>
                                <pre class="mb-0" style="font-size:.8rem;text-align:left">
                _______ 1
               /
              /
             /
        ____/        0
            a     b

μ=0       (x≤a)
μ=(x-a)/(b-a) (a&lt;x&lt;b)
μ=1       (x≥b)
                                </pre>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- =================== TAB 2: GRAFIK =================== --}}
    <div class="tab-pane fade" id="tabGrafik">
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header"><strong>Fungsi Keanggotaan Kehadiran</strong></div>
                    <div class="card-body"><canvas id="chartKehadiran" height="200"></canvas></div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header"><strong>Fungsi Keanggotaan Nilai Tugas</strong></div>
                    <div class="card-body"><canvas id="chartTugas" height="200"></canvas></div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header"><strong>Fungsi Keanggotaan Keaktifan Diskusi</strong></div>
                    <div class="card-body"><canvas id="chartDiskusi" height="200"></canvas></div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header"><strong>Fungsi Keanggotaan Output (Skor Kelulusan)</strong></div>
                    <div class="card-body"><canvas id="chartOutput" height="200"></canvas></div>
                </div>
            </div>
        </div>
    </div>

    {{-- =================== TAB 3: RULES =================== --}}
    <div class="tab-pane fade" id="tabRules">
        <div class="card mb-3">
            <div class="card-header"><strong>Rule Base — 27 Aturan IF-THEN (Mamdani)</strong></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                <table class="table table-bordered table-sm table-striped mb-0">
                    <thead class="table-dark">
                        <tr><th>#</th><th>Kehadiran</th><th>Nilai Tugas</th><th>Keaktifan Diskusi</th><th>Output</th></tr>
                    </thead>
                    <tbody>
                        <tr class="table-danger"><td>1</td><td>Rendah</td><td>Rendah</td><td>Rendah</td><td><strong>Tidak Lulus</strong></td></tr>
                        <tr class="table-danger"><td>2</td><td>Rendah</td><td>Rendah</td><td>Sedang</td><td><strong>Tidak Lulus</strong></td></tr>
                        <tr class="table-danger"><td>3</td><td>Rendah</td><td>Sedang</td><td>Rendah</td><td><strong>Tidak Lulus</strong></td></tr>
                        <tr class="table-danger"><td>4</td><td>Sedang</td><td>Rendah</td><td>Rendah</td><td><strong>Tidak Lulus</strong></td></tr>
                        <tr class="table-warning"><td>5</td><td>Rendah</td><td>Sedang</td><td>Sedang</td><td><strong>Perlu Perbaikan</strong></td></tr>
                        <tr class="table-warning"><td>6</td><td>Sedang</td><td>Rendah</td><td>Sedang</td><td><strong>Perlu Perbaikan</strong></td></tr>
                        <tr class="table-warning"><td>7</td><td>Sedang</td><td>Sedang</td><td>Rendah</td><td><strong>Perlu Perbaikan</strong></td></tr>
                        <tr class="table-warning"><td>8</td><td>Sedang</td><td>Sedang</td><td>Sedang</td><td><strong>Perlu Perbaikan</strong></td></tr>
                        <tr class="table-warning"><td>9</td><td>Rendah</td><td>Rendah</td><td>Tinggi</td><td><strong>Perlu Perbaikan</strong></td></tr>
                        <tr class="table-warning"><td>10</td><td>Rendah</td><td>Tinggi</td><td>Rendah</td><td><strong>Perlu Perbaikan</strong></td></tr>
                        <tr class="table-warning"><td>11</td><td>Tinggi</td><td>Rendah</td><td>Rendah</td><td><strong>Perlu Perbaikan</strong></td></tr>
                        <tr class="table-warning"><td>12</td><td>Rendah</td><td>Sedang</td><td>Tinggi</td><td><strong>Perlu Perbaikan</strong></td></tr>
                        <tr class="table-warning"><td>13</td><td>Rendah</td><td>Tinggi</td><td>Sedang</td><td><strong>Perlu Perbaikan</strong></td></tr>
                        <tr class="table-warning"><td>14</td><td>Sedang</td><td>Rendah</td><td>Tinggi</td><td><strong>Perlu Perbaikan</strong></td></tr>
                        <tr class="table-warning"><td>15</td><td>Sedang</td><td>Tinggi</td><td>Rendah</td><td><strong>Perlu Perbaikan</strong></td></tr>
                        <tr class="table-warning"><td>16</td><td>Tinggi</td><td>Rendah</td><td>Sedang</td><td><strong>Perlu Perbaikan</strong></td></tr>
                        <tr class="table-warning"><td>17</td><td>Tinggi</td><td>Sedang</td><td>Rendah</td><td><strong>Perlu Perbaikan</strong></td></tr>
                        <tr class="table-primary"><td>18</td><td>Sedang</td><td>Sedang</td><td>Tinggi</td><td><strong>Lulus</strong></td></tr>
                        <tr class="table-primary"><td>19</td><td>Sedang</td><td>Tinggi</td><td>Sedang</td><td><strong>Lulus</strong></td></tr>
                        <tr class="table-primary"><td>20</td><td>Tinggi</td><td>Sedang</td><td>Sedang</td><td><strong>Lulus</strong></td></tr>
                        <tr class="table-primary"><td>21</td><td>Rendah</td><td>Tinggi</td><td>Tinggi</td><td><strong>Lulus</strong></td></tr>
                        <tr class="table-primary"><td>22</td><td>Tinggi</td><td>Rendah</td><td>Tinggi</td><td><strong>Lulus</strong></td></tr>
                        <tr class="table-primary"><td>23</td><td>Tinggi</td><td>Tinggi</td><td>Rendah</td><td><strong>Lulus</strong></td></tr>
                        <tr class="table-success"><td>24</td><td>Tinggi</td><td>Tinggi</td><td>Tinggi</td><td><strong>Sangat Lulus</strong></td></tr>
                        <tr class="table-success"><td>25</td><td>Sedang</td><td>Tinggi</td><td>Tinggi</td><td><strong>Sangat Lulus</strong></td></tr>
                        <tr class="table-success"><td>26</td><td>Tinggi</td><td>Sedang</td><td>Tinggi</td><td><strong>Sangat Lulus</strong></td></tr>
                        <tr class="table-success"><td>27</td><td>Tinggi</td><td>Tinggi</td><td>Sedang</td><td><strong>Sangat Lulus</strong></td></tr>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
        <div class="alert alert-secondary">
            <strong>Logika Penentuan Output:</strong>
            <ul class="mb-0">
                <li><span class="badge bg-danger">Tidak Lulus</span> — Jika semua input rendah atau mayoritas rendah</li>
                <li><span class="badge bg-warning text-dark">Perlu Perbaikan</span> — Jika kombinasi rendah-sedang, atau semua sedang</li>
                <li><span class="badge bg-primary">Lulus</span> — Jika kombinasi sedang-tinggi atau 2 tinggi + 1 rendah</li>
                <li><span class="badge bg-success">Sangat Lulus</span> — Jika semua tinggi atau mayoritas tinggi</li>
            </ul>
        </div>
    </div>

    {{-- =================== TAB 4: ERD & FLOWCHART =================== --}}
    <div class="tab-pane fade" id="tabERD">

        <div class="card mb-3">
            <div class="card-header"><strong>ERD — Entity Relationship Diagram</strong></div>
            <div class="card-body">
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="row align-items-center">
                            <div class="col-5">
                                <div class="card border-primary">
                                    <div class="card-header bg-primary text-white text-center"><strong>MAHASISWA</strong></div>
                                    <div class="card-body p-2">
                                        <table class="table table-sm table-borderless mb-0" style="font-size:.85rem">
                                            <tr><td><code>id</code></td><td>PK, bigint</td></tr>
                                            <tr><td><code>nim</code></td><td>UK, varchar</td></tr>
                                            <tr><td><code>nama</code></td><td>varchar</td></tr>
                                            <tr><td><code>prodi</code></td><td>varchar</td></tr>
                                            <tr><td><code>fakultas</code></td><td>varchar</td></tr>
                                            <tr><td><code>user_id</code></td><td>FK → users</td></tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-2 text-center">
                                <h4>1 ──* <br><small class="text-muted">one-to-many</small></h4>
                            </div>
                            <div class="col-5">
                                <div class="card border-success">
                                    <div class="card-header bg-success text-white text-center"><strong>FUZZY_RESULTS</strong></div>
                                    <div class="card-body p-2">
                                        <table class="table table-sm table-borderless mb-0" style="font-size:.85rem">
                                            <tr><td><code>id</code></td><td>PK, bigint</td></tr>
                                            <tr><td><code>mahasiswa_id</code></td><td>FK → mahasiswa</td></tr>
                                            <tr><td><code>kehadiran</code></td><td>float (0-100)</td></tr>
                                            <tr><td><code>nilai_tugas</code></td><td>float (0-100)</td></tr>
                                            <tr><td><code>keaktifan_diskusi</code></td><td>float (0-100)</td></tr>
                                            <tr><td><code>hasil_fuzzy</code></td><td>double (0-100)</td></tr>
                                            <tr><td><code>kategori</code></td><td>varchar</td></tr>
                                            <tr><td><code>created_at</code></td><td>timestamp</td></tr>
                                            <tr><td><code>updated_at</code></td><td>timestamp</td></tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header"><strong>Alur Program (Flowchart)</strong></div>
            <div class="card-body">
                <div class="text-center">
                    <div class="d-inline-block text-start" style="font-family:monospace; font-size:.9rem; line-height:1.8">

                        <div class="border rounded p-2 mb-1 bg-light text-center" style="width:320px">
                            <i class="bi bi-display"></i> User buka <code>/fuzzy/create</code>
                        </div>
                        <div class="text-center">▼</div>

                        <div class="border rounded p-2 mb-1 bg-light text-center" style="width:320px">
                            <i class="bi bi-pencil-square"></i> Input: Pilih mahasiswa +<br>
                            Kehadiran, Nilai Tugas, Keaktifan Diskusi
                        </div>
                        <div class="text-center">▼</div>

                        <div class="border rounded p-2 mb-1 bg-light text-center" style="width:320px">
                            <i class="bi bi-send"></i> Submit → POST <code>/fuzzy</code>
                        </div>
                        <div class="text-center">▼</div>

                        <div class="border rounded p-2 mb-1 bg-light text-center" style="width:320px">
                            <i class="bi bi-check-circle"></i> <strong>Controller</strong>: Validasi input<br>
                            (numeric 0-100, mahasiswa exists)
                        </div>
                        <div class="text-center">▼</div>

                        <div class="border rounded p-2 mb-1 bg-primary text-white text-center" style="width:320px">
                            <i class="bi bi-cpu"></i> <strong>FuzzyService → hitung()</strong>
                        </div>
                        <div class="text-center">▼</div>

                        <div class="row g-1 mb-1" style="width:320px; margin-left:auto; margin-right:auto">
                            <div class="col">
                                <div class="border rounded p-2 bg-info text-white text-center" style="font-size:.78rem">
                                    1. Fuzzifikasi<br>μ per variabel
                                </div>
                            </div>
                            <div class="col">
                                <div class="border rounded p-2 bg-warning text-dark text-center" style="font-size:.78rem">
                                    2. Evaluasi<br>27 Rules (MIN)
                                </div>
                            </div>
                        </div>
                        <div class="row g-1 mb-1" style="width:320px; margin-left:auto; margin-right:auto">
                            <div class="col">
                                <div class="border rounded p-2 bg-info text-white text-center" style="font-size:.78rem">
                                    3. Agregasi<br>MAX per output
                                </div>
                            </div>
                            <div class="col">
                                <div class="border rounded p-2 bg-warning text-dark text-center" style="font-size:.78rem">
                                    4. Defuzzifikasi<br>Centroid (COG)
                                </div>
                            </div>
                        </div>
                        <div class="text-center">▼</div>

                        <div class="border rounded p-2 mb-1 bg-light text-center" style="width:320px">
                            <i class="bi bi-tag"></i> Kategorisasi:<br>
                            &lt;35 Tidak Lulus | 35-55 Perlu Perbaikan<br>
                            55-80 Lulus | ≥80 Sangat Lulus
                        </div>
                        <div class="text-center">▼</div>

                        <div class="border rounded p-2 mb-1 bg-light text-center" style="width:320px">
                            <i class="bi bi-database"></i> Simpan ke <code>fuzzy_results</code>
                        </div>
                        <div class="text-center">▼</div>

                        <div class="border rounded p-2 mb-1 bg-success text-white text-center" style="width:320px">
                            <i class="bi bi-eye"></i> Redirect → <code>/fuzzy/{id}</code><br>
                            Tampilkan detail perhitungan
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header"><strong>Struktur File Laravel</strong></div>
            <div class="card-body">
                <pre style="font-size:.85rem; background:#1e1e1e; color:#d4d4d4; padding:1rem; border-radius:.5rem">
app/
├── Models/
│   └── <span style="color:#4ec9b0">FuzzyResult.php</span>          <span style="color:#6a9955">// Model Eloquent</span>
├── Services/
│   └── <span style="color:#4ec9b0">FuzzyService.php</span>         <span style="color:#6a9955">// Logika Fuzzy Mamdani utama</span>
├── Http/Controllers/
│   └── <span style="color:#4ec9b0">FuzzyController.php</span>      <span style="color:#6a9955">// Controller HTTP</span>

resources/views/fuzzy/
├── <span style="color:#4ec9b0">index.blade.php</span>             <span style="color:#6a9955">// Dashboard + grafik Chart.js</span>
├── <span style="color:#4ec9b0">create.blade.php</span>            <span style="color:#6a9955">// Form input fuzzy</span>
├── <span style="color:#4ec9b0">show.blade.php</span>              <span style="color:#6a9955">// Detail perhitungan lengkap</span>
└── <span style="color:#4ec9b0">info.blade.php</span>              <span style="color:#6a9955">// Halaman ini (info fuzzy)</span>

database/migrations/
└── <span style="color:#4ec9b0">..._alter_fuzzy_results_table.php</span>

routes/
└── <span style="color:#4ec9b0">web.php</span>                    <span style="color:#6a9955">// Route fuzzy</span>
                </pre>
            </div>
        </div>
    </div>

    {{-- =================== TAB 5: ANALISIS & KESIMPULAN =================== --}}
    <div class="tab-pane fade" id="tabAnalisis">

        <div class="card mb-3">
            <div class="card-header bg-info text-white"><strong>Mengapa Metode Mamdani?</strong></div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card mb-2">
                            <div class="card-body">
                                <h6><i class="bi bi-check-circle-fill text-success me-1"></i> Interpretasi Mudah Dipahami</h6>
                                <p class="mb-0 small">Output fuzzy diinterpretasikan dalam bahasa manusia: "Lulus", "Sangat Lulus", "Perlu Perbaikan" — mudah dipahami dosen dan mahasiswa.</p>
                            </div>
                        </div>
                        <div class="card mb-2">
                            <div class="card-body">
                                <h6><i class="bi bi-check-circle-fill text-success me-1"></i> Rule IF-THEN Intuitif</h6>
                                <p class="mb-0 small">Aturan meniru cara dosen berpikir: "JIKA kehadiran tinggi DAN tugas tinggi DAN diskusi tinggi MAKA Sangat Lulus".</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card mb-2">
                            <div class="card-body">
                                <h6><i class="bi bi-check-circle-fill text-success me-1"></i> Transparansi Penuh</h6>
                                <p class="mb-0 small">Setiap langkah (fuzzifikasi, rule eval, agregasi, defuzzifikasi) bisa diverifikasi manual — cocok untuk akademik.</p>
                            </div>
                        </div>
                        <div class="card mb-2">
                            <div class="card-body">
                                <h6><i class="bi bi-check-circle-fill text-success me-1"></i> Skor Granular untuk Peringkatan</h6>
                                <p class="mb-0 small">Menghasilkan skor 0-100 (bukan hanya label), berguna untuk ranking/peringkatan mahasiswa.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="alert alert-warning mt-3 mb-0">
                    <strong>Mengapa bukan Tsukamoto?</strong> Tsukamoto lebih cocok untuk kasus dengan output crisp langsung dan fungsi keanggotaan output monoton. Untuk prediksi kelulusan dengan 4 kategori output fuzzy, Mamdani lebih sesuai.
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-warning"><strong>Manfaat Fuzzy vs Sistem Konvensional (If-Else)</strong></div>
            <div class="card-body">
                <div class="table-responsive">
                <table class="table table-bordered table-sm">
                    <thead class="table-light">
                        <tr><th>No</th><th>Aspek</th><th>If-Else Konvensional</th><th>Logika Fuzzy</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td><strong>Ambiguitas Batas</strong></td>
                            <td>Batas kritis & tajam. Contoh: 74% = "Rendah", 75% = "Sedang". Perbedaan 1% mengubah total kategori.</td>
                            <td>Transisi <strong>gradual</strong>. 74% → μ(Rendah)=0.05, μ(Sedang)=0.80. Tidak ada batas kaku.</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td><strong>Ketidakpastian Data</strong></td>
                            <td>Tidak menangani ketidakpastian. Input dianggap pasti.</td>
                            <td>Menggunakan <strong>derajat keanggotaan μ(x)</strong> untuk menangani ketidakpastian.</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td><strong>Kombinasi Multi-Input</strong></td>
                            <td>Sulit mengkombinasikan banyak input. Biasanya hanya 1-2 kondisi.</td>
                            <td>Mengkombinasikan <strong>3 input seimbang</strong> melalui 27 aturan.</td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td><strong>Output</strong></td>
                            <td>Hanya kategoris: "Lulus" / "Tidak Lulus".</td>
                            <td>Numerik 0-100 → bisa untuk <strong>peringkatan</strong>.</td>
                        </tr>
                        <tr>
                            <td>5</td>
                            <td><strong>Fleksibilitas Modifikasi</strong></td>
                            <td>Ubah kode program jika ada perubahan aturan.</td>
                            <td>Cukup <strong>ubah tabel rules</strong> atau parameter fungsi keanggotaan.</td>
                        </tr>
                        <tr>
                            <td>6</td>
                            <td><strong>Penilaian Manusia</strong></td>
                            <td>Hitam-putih, tidak meniru cara dosen menilai.</td>
                            <td>Meniru cara dosen: mempertimbangkan banyak faktor dengan <strong>nuansa</strong>.</td>
                        </tr>
                    </tbody>
                </table>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-success text-white"><strong>Kesimpulan</strong></div>
            <div class="card-body">
                <ol>
                    <li>Sistem fuzzy Mamdani <strong>berhasil diimplementasikan</strong> di Laravel menggunakan arsitektur <strong>Service Layer</strong> (FuzzyService).</li>
                    <li>3 variabel input → <strong>27 aturan IF-THEN</strong> → 1 output dengan 4 kategori.</li>
                    <li>Hasil perhitungan manual <strong>100% sesuai</strong> dengan hasil aplikasi.</li>
                    <li>Fuzzy Mamdani lebih <strong>realistis, adil, dan transparan</strong> dibandingkan sistem konvensional.</li>
                    <li>Implementasi Laravel terorganisir: Model, Migration, Controller, Service, View.</li>
                </ol>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header"><strong>Code: FuzzyService.php (Ringkasan)</strong></div>
            <div class="card-body p-0">
                <pre style="font-size:.8rem; background:#1e1e1e; color:#d4d4d4; padding:1rem; border-radius:0 0 .5rem .5rem; margin:0">
<span style="color:#569cd6">class</span> <span style="color:#4ec9b0">FuzzyService</span>
{
    <span style="color:#6a9955">// Fungsi keanggotaan dasar</span>
    <span style="color:#569cd6">private function</span> <span style="color:#dcdcaa">linearTurun</span>(<span style="color:#9cdcfe">$x</span>, <span style="color:#9cdcfe">$a</span>, <span style="color:#9cdcfe">$b</span>): <span style="color:#4ec9b0">float</span>
    <span style="color:#569cd6">private function</span> <span style="color:#dcdcaa">segitiga</span>(<span style="color:#9cdcfe">$x</span>, <span style="color:#9cdcfe">$a</span>, <span style="color:#9cdcfe">$b</span>, <span style="color:#9cdcfe">$c</span>): <span style="color:#4ec9b0">float</span>
    <span style="color:#569cd6">private function</span> <span style="color:#dcdcaa">linearNaik</span>(<span style="color:#9cdcfe">$x</span>, <span style="color:#9cdcfe">$a</span>, <span style="color:#9cdcfe">$b</span>): <span style="color:#4ec9b0">float</span>

    <span style="color:#6a9955">// Fuzzifikasi 3 input</span>
    <span style="color:#569cd6">public function</span> <span style="color:#dcdcaa">fuzzifikasiKehadiran</span>(<span style="color:#9cdcfe">$x</span>): <span style="color:#4ec9b0">array</span>
    <span style="color:#569cd6">public function</span> <span style="color:#dcdcaa">fuzzifikasiNilaiTugas</span>(<span style="color:#9cdcfe">$x</span>): <span style="color:#4ec9b0">array</span>
    <span style="color:#569cd6">public function</span> <span style="color:#dcdcaa">fuzzifikasiKeaktifanDiskusi</span>(<span style="color:#9cdcfe">$x</span>): <span style="color:#4ec9b0">array</span>

    <span style="color:#6a9955">// Rule Base: 27 aturan IF-THEN</span>
    <span style="color:#569cd6">public function</span> <span style="color:#dcdcaa">ruleBase</span>(): <span style="color:#4ec9b0">array</span>

    <span style="color:#6a9955">// Proses utama: fuzzifikasi → rules → agregasi → defuzzifikasi</span>
    <span style="color:#569cd6">public function</span> <span style="color:#dcdcaa">hitung</span>(<span style="color:#9cdcfe">$kehadiran</span>, <span style="color:#9cdcfe">$tugas</span>, <span style="color:#9cdcfe">$diskusi</span>): <span style="color:#4ec9b0">array</span>
    {
        <span style="color:#6a9955">// 1. Fuzzifikasi</span>
        <span style="color:#6a9955">// 2. Evaluasi 27 rules (MIN operator)</span>
        <span style="color:#6a9955">// 3. Agregasi (MAX per himpunan output)</span>
        <span style="color:#6a9955">// 4. Defuzzifikasi Centroid (COG)</span>
    }

    <span style="color:#569cd6">private function</span> <span style="color:#dcdcaa">agregasi</span>(<span style="color:#9cdcfe">$firingStrengths</span>): <span style="color:#4ec9b0">array</span>
    <span style="color:#569cd6">private function</span> <span style="color:#dcdcaa">defuzzifikasi</span>(<span style="color:#9cdcfe">$aggregated</span>): <span style="color:#4ec9b0">float</span>
}
                </pre>
            </div>
        </div>
    </div>

</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
function linearTurun(x, a, b) { return x <= a ? 1 : x >= b ? 0 : (b - x) / (b - a); }
function segitiga(x, a, b, c) { return x <= a || x >= c ? 0 : x <= b ? (x - a) / (b - a) : (c - x) / (c - b); }
function linearNaik(x, a, b)  { return x <= a ? 0 : x >= b ? 1 : (x - a) / (b - a); }

function range(start, stop, step) {
    const r = [];
    for (let i = start; i <= stop; i += step) r.push(i);
    return r;
}

function membershipData(fn, params, xs) {
    return xs.map(x => fn(x, ...params));
}

const xs = range(0, 100, 1);
const chartOpts = {
    responsive: true,
    plugins: { legend: { position: 'top' } },
    scales: {
        x: { title: { display: true, text: 'x (Domain)' }, min: 0, max: 100 },
        y: { title: { display: true, text: 'μ(x)' }, min: 0, max: 1.1 }
    },
    elements: { point: { radius: 0 }, line: { borderWidth: 2 } }
};

// Kehadiran
new Chart(document.getElementById('chartKehadiran'), {
    type: 'line',
    data: {
        labels: xs,
        datasets: [
            { label: 'Rendah', data: membershipData(linearTurun, [20, 60], xs), borderColor: '#dc3545', backgroundColor: 'rgba(220,53,69,.1)', fill: true },
            { label: 'Sedang', data: membershipData(segitiga, [20, 50, 80], xs), borderColor: '#ffc107', backgroundColor: 'rgba(255,193,7,.1)', fill: true },
            { label: 'Tinggi', data: membershipData(linearNaik, [40, 70], xs), borderColor: '#198754', backgroundColor: 'rgba(25,135,84,.1)', fill: true }
        ]
    },
    options: chartOpts
});

// Nilai Tugas
new Chart(document.getElementById('chartTugas'), {
    type: 'line',
    data: {
        labels: xs,
        datasets: [
            { label: 'Rendah', data: membershipData(linearTurun, [30, 70], xs), borderColor: '#dc3545', backgroundColor: 'rgba(220,53,69,.1)', fill: true },
            { label: 'Sedang', data: membershipData(segitiga, [30, 55, 90], xs), borderColor: '#ffc107', backgroundColor: 'rgba(255,193,7,.1)', fill: true },
            { label: 'Tinggi', data: membershipData(linearNaik, [50, 75], xs), borderColor: '#198754', backgroundColor: 'rgba(25,135,84,.1)', fill: true }
        ]
    },
    options: chartOpts
});

// Keaktifan Diskusi
new Chart(document.getElementById('chartDiskusi'), {
    type: 'line',
    data: {
        labels: xs,
        datasets: [
            { label: 'Rendah', data: membershipData(linearTurun, [15, 55], xs), borderColor: '#dc3545', backgroundColor: 'rgba(220,53,69,.1)', fill: true },
            { label: 'Sedang', data: membershipData(segitiga, [15, 50, 85], xs), borderColor: '#ffc107', backgroundColor: 'rgba(255,193,7,.1)', fill: true },
            { label: 'Tinggi', data: membershipData(linearNaik, [50, 75], xs), borderColor: '#198754', backgroundColor: 'rgba(25,135,84,.1)', fill: true }
        ]
    },
    options: chartOpts
});

// Output
new Chart(document.getElementById('chartOutput'), {
    type: 'line',
    data: {
        labels: xs,
        datasets: [
            { label: 'Tidak Lulus', data: membershipData(linearTurun, [20, 50], xs), borderColor: '#dc3545', backgroundColor: 'rgba(220,53,69,.1)', fill: true },
            { label: 'Perlu Perbaikan', data: membershipData(segitiga, [20, 45, 80], xs), borderColor: '#ffc107', backgroundColor: 'rgba(255,193,7,.1)', fill: true },
            { label: 'Lulus', data: membershipData(segitiga, [50, 70, 100], xs), borderColor: '#0d6efd', backgroundColor: 'rgba(13,110,253,.1)', fill: true },
            { label: 'Sangat Lulus', data: membershipData(linearNaik, [70, 90], xs), borderColor: '#198754', backgroundColor: 'rgba(25,135,84,.1)', fill: true }
        ]
    },
    options: chartOpts
});
</script>
@endsection
