@extends('layouts.app')
@section('content')

<h2>Fuzzy Mamdani - Manajemen Belajar</h2>
<p class="text-muted">Prediksi kelulusan mata kuliah berdasarkan kehadiran, nilai tugas, dan keaktifan diskusi.</p>

@if(in_array(auth()->user()->role, ['admin', 'operator', 'dosen']))
<a href="{{ route('fuzzy.create') }}" class="btn btn-primary mb-3">+ Evaluasi Baru</a>
@endif

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(!$results->isEmpty())

<!-- Ringkasan -->
<div class="row mb-4">
    <div class="col-6 col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body text-center">
                <h6>Total Evaluasi</h6>
                <h2>{{ $results->count() }}</h2>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body text-center">
                <h6>Rata-rata Skor Fuzzy</h6>
                <h2>{{ $rata2 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body text-center">
                <h6>Lulus + Sangat Lulus</h6>
                <h2>{{ $kategoriCount['Lulus'] + $kategoriCount['Sangat Lulus'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-white bg-danger">
            <div class="card-body text-center">
                <h6>Tidak Lulus</h6>
                <h2>{{ $kategoriCount['Tidak Lulus'] }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- Grafik -->
<div class="row mb-4">
    <!-- Bar Chart: Skor Fuzzy per Mahasiswa -->
    <div class="col-12 col-md-8">
        <div class="card mb-3 mb-md-0">
            <div class="card-header"><strong>Skor Fuzzy per Mahasiswa</strong></div>
            <div class="card-body">
                <canvas id="barChart" height="100"></canvas>
            </div>
        </div>
    </div>

    <!-- Doughnut Chart: Distribusi Kategori -->
    <div class="col-12 col-md-4">
        <div class="card">
            <div class="card-header"><strong>Distribusi Kategori</strong></div>
            <div class="card-body">
                <canvas id="doughnutChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Radar Chart: Input vs Output -->
<div class="row mb-4">
    <div class="col-12 col-md-6">
        <div class="card mb-3 mb-md-0">
            <div class="card-header"><strong>Perbandingan Input (Rata-rata)</strong></div>
            <div class="card-body">
                <canvas id="radarChart" height="200"></canvas>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6">
        <div class="card">
            <div class="card-header"><strong>Rata-rata Input per Mahasiswa</strong></div>
            <div class="card-body">
                <canvas id="stackedChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Data -->
<div class="table-responsive">
<table class="table table-bordered table-striped mb-0">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama Mahasiswa</th>
            <th>Kehadiran (%)</th>
            <th>Nilai Tugas</th>
            <th>Keaktifan Diskusi</th>
            <th>Skor Fuzzy</th>
            <th>Kategori</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($results as $r)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $r->mahasiswa->nim ?? '-' }}</td>
            <td>{{ $r->mahasiswa->nama ?? '-' }}</td>
            <td>{{ number_format($r->kehadiran, 1) }}</td>
            <td>{{ number_format($r->nilai_tugas, 1) }}</td>
            <td>{{ number_format($r->keaktifan_diskusi, 1) }}</td>
            <td><strong>{{ number_format($r->hasil_fuzzy, 2) }}</strong></td>
            <td>
                @switch($r->kategori)
                    @case('Sangat Lulus')
                        <span class="badge bg-success">Sangat Lulus</span>
                        @break
                    @case('Lulus')
                        <span class="badge bg-primary">Lulus</span>
                        @break
                    @case('Perlu Perbaikan')
                        <span class="badge bg-warning text-dark">Perlu Perbaikan</span>
                        @break
                    @case('Tidak Lulus')
                        <span class="badge bg-danger">Tidak Lulus</span>
                        @break
                @endswitch
            </td>
            <td>
                <a href="{{ route('fuzzy.show-detail', $r->id) }}" class="btn btn-info btn-sm">Detail</a>
                @if(in_array(auth()->user()->role, ['admin', 'operator']))
                <form action="{{ route('fuzzy.destroy', $r->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">Hapus</button>
                </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>

@else
<div class="alert alert-warning">Belum ada data evaluasi fuzzy.</div>
@endif

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
const labels = @json($chartLabels);
const scores = @json($chartScores);
const kehadiran = @json($chartKehadiran);
const tugas = @json($chartTugas);
const diskusi = @json($chartDiskusi);
const kategori = @json($kategoriCount);

const colorSangatLulus = '#198754';
const colorLulus       = '#0d6efd';
const colorPerlu       = '#ffc107';
const colorTidak       = '#dc3545';

// Bar Chart - Skor Fuzzy per Mahasiswa
new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Skor Fuzzy',
            data: scores,
            backgroundColor: scores.map(s =>
                s >= 80 ? colorSangatLulus :
                s >= 55 ? colorLulus :
                s >= 35 ? colorPerlu : colorTidak
            ),
            borderRadius: 4
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => `Skor: ${ctx.raw}`
                }
            }
        },
        scales: {
            y: { beginAtZero: true, max: 100, title: { display: true, text: 'Skor' } }
        }
    }
});

// Doughnut Chart - Distribusi Kategori
new Chart(document.getElementById('doughnutChart'), {
    type: 'doughnut',
    data: {
        labels: ['Sangat Lulus', 'Lulus', 'Perlu Perbaikan', 'Tidak Lulus'],
        datasets: [{
            data: [kategori['Sangat Lulus'], kategori['Lulus'], kategori['Perlu Perbaikan'], kategori['Tidak Lulus']],
            backgroundColor: [colorSangatLulus, colorLulus, colorPerlu, colorTidak]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});

// Radar Chart - Rata-rata Input
const avgKehadiran = kehadiran.length ? (kehadiran.reduce((a,b)=>a+b,0)/kehadiran.length).toFixed(1) : 0;
const avgTugas     = tugas.length ? (tugas.reduce((a,b)=>a+b,0)/tugas.length).toFixed(1) : 0;
const avgDiskusi   = diskusi.length ? (diskusi.reduce((a,b)=>a+b,0)/diskusi.length).toFixed(1) : 0;
const avgSkor      = scores.length ? (scores.reduce((a,b)=>a+b,0)/scores.length).toFixed(1) : 0;

new Chart(document.getElementById('radarChart'), {
    type: 'radar',
    data: {
        labels: ['Kehadiran', 'Nilai Tugas', 'Keaktifan Diskusi', 'Skor Fuzzy'],
        datasets: [{
            label: 'Rata-rata (%)',
            data: [avgKehadiran, avgTugas, avgDiskusi, avgSkor],
            backgroundColor: 'rgba(13, 110, 253, 0.2)',
            borderColor: '#0d6efd',
            pointBackgroundColor: '#0d6efd'
        }]
    },
    options: {
        responsive: true,
        scales: {
            r: { beginAtZero: true, max: 100 }
        },
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});

// Stacked Bar - Input per Mahasiswa
new Chart(document.getElementById('stackedChart'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [
            {
                label: 'Kehadiran',
                data: kehadiran,
                backgroundColor: '#0d6efd'
            },
            {
                label: 'Tugas',
                data: tugas,
                backgroundColor: '#198754'
            },
            {
                label: 'Diskusi',
                data: diskusi,
                backgroundColor: '#ffc107'
            }
        ]
    },
    options: {
        responsive: true,
        scales: {
            x: { stacked: false },
            y: { beginAtZero: true, max: 100 }
        },
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});
</script>
@endsection
