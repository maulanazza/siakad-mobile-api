@extends('layouts.app')
@section('content')

<h2>Detail Perhitungan Fuzzy Mamdani</h2>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row">
    <div class="col-12 col-md-6">
        <div class="card mb-3">
            <div class="card-header bg-info text-white"><strong>Data Mahasiswa & Input</strong></div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><td style="width:40%">NIM</td><td>: {{ $result->mahasiswa->nim ?? '-' }}</td></tr>
                    <tr><td>Nama</td><td>: {{ $result->mahasiswa->nama ?? '-' }}</td></tr>
                    <tr><td>Prodi</td><td>: {{ $result->mahasiswa->prodi ?? '-' }}</td></tr>
                    <tr><td>Fakultas</td><td>: {{ $result->mahasiswa->fakultas ?? '-' }}</td></tr>
                </table>
                <hr>
                <h6>Input:</h6>
                <table class="table table-sm table-borderless mb-0">
                    <tr><td style="width:40%">Kehadiran</td><td>: <strong>{{ $hasil['input']['kehadiran'] }}%</strong></td></tr>
                    <tr><td>Nilai Tugas</td><td>: <strong>{{ $hasil['input']['nilai_tugas'] }}</strong></td></tr>
                    <tr><td>Keaktifan Diskusi</td><td>: <strong>{{ $hasil['input']['keaktifan_diskusi'] }}</strong></td></tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6">
        <div class="card mb-3">
            <div class="card-header bg-success text-white"><strong>Hasil Output</strong></div>
            <div class="card-body text-center">
                <h1 class="display-4">{{ number_format($hasil['hasil_fuzzy'], 2) }}</h1>
                <h4>
                    @switch($hasil['kategori'])
                        @case('Sangat Lulus')
                            <span class="badge bg-success fs-5">Sangat Lulus</span>
                            @break
                        @case('Lulus')
                            <span class="badge bg-primary fs-5">Lulus</span>
                            @break
                        @case('Perlu Perbaikan')
                            <span class="badge bg-warning text-dark fs-5">Perlu Perbaikan</span>
                            @break
                        @case('Tidak Lulus')
                            <span class="badge bg-danger fs-5">Tidak Lulus</span>
                            @break
                    @endswitch
                </h4>
                <p class="text-muted mt-2">Skor Evaluasi Kelulusan</p>
            </div>
        </div>
    </div>
</div>

<!-- Fuzzifikasi -->
<div class="card mb-3">
    <div class="card-header"><strong>1. Fuzzifikasi (Derajat Keanggotaan)</strong></div>
    <div class="card-body">
        <div class="row">
            <div class="col-12 col-md-4 mb-3 mb-md-0">
                <h6>Kehadiran = {{ $hasil['input']['kehadiran'] }}%</h6>
                <div class="table-responsive">
                <table class="table table-sm table-bordered mb-0">
                    <thead class="table-light"><tr><th>Himpunan</th><th>μ(x)</th></tr></thead>
                    <tbody>
                        @foreach($hasil['fuzzifikasi']['kehadiran'] as $nama => $nilai)
                        <tr>
                            <td>{{ $nama }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1 me-2">
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar {{ $nilai > 0 ? 'bg-info' : 'bg-secondary' }}"
                                                 style="width: {{ $nilai * 100 }}%">{{ round($nilai * 100, 1) }}%</div>
                                        </div>
                                    </div>
                                    <span>{{ round($nilai, 4) }}</span>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            </div>
            <div class="col-12 col-md-4 mb-3 mb-md-0">
                <h6>Nilai Tugas = {{ $hasil['input']['nilai_tugas'] }}</h6>
                <div class="table-responsive">
                <table class="table table-sm table-bordered mb-0">
                    <thead class="table-light"><tr><th>Himpunan</th><th>μ(x)</th></tr></thead>
                    <tbody>
                        @foreach($hasil['fuzzifikasi']['nilai_tugas'] as $nama => $nilai)
                        <tr>
                            <td>{{ $nama }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1 me-2">
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar {{ $nilai > 0 ? 'bg-info' : 'bg-secondary' }}"
                                                 style="width: {{ $nilai * 100 }}%">{{ round($nilai * 100, 1) }}%</div>
                                        </div>
                                    </div>
                                    <span>{{ round($nilai, 4) }}</span>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <h6>Keaktifan Diskusi = {{ $hasil['input']['keaktifan_diskusi'] }}</h6>
                <div class="table-responsive">
                <table class="table table-sm table-bordered mb-0">
                    <thead class="table-light"><tr><th>Himpunan</th><th>μ(x)</th></tr></thead>
                    <tbody>
                        @foreach($hasil['fuzzifikasi']['keaktifan_diskusi'] as $nama => $nilai)
                        <tr>
                            <td>{{ $nama }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1 me-2">
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar {{ $nilai > 0 ? 'bg-info' : 'bg-secondary' }}"
                                                 style="width: {{ $nilai * 100 }}%">{{ round($nilai * 100, 1) }}%</div>
                                        </div>
                                    </div>
                                    <span>{{ round($nilai, 4) }}</span>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Rule Evaluation -->
<div class="card mb-3">
    <div class="card-header"><strong>2. Evaluasi Rule (Fuzzy Inference)</strong></div>
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-sm table-bordered table-striped mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Rule (IF-THEN)</th>
                    <th>μ(Kehadiran)</th>
                    <th>μ(Tugas)</th>
                    <th>μ(Diskusi)</th>
                    <th>Min (α-cut)</th>
                    <th>Output</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hasil['rules'] as $i => $rule)
                <tr class="{{ $rule['strength'] > 0 ? 'table-success' : '' }}">
                    <td>{{ $i + 1 }}</td>
                    <td><small>{{ $rule['rule'] }}</small></td>
                    <td>{{ round($rule['kehadiran_membership'], 4) }}</td>
                    <td>{{ round($rule['tugas_membership'], 4) }}</td>
                    <td>{{ round($rule['diskusi_membership'], 4) }}</td>
                    <td><strong>{{ round($rule['strength'], 4) }}</strong></td>
                    <td>
                        <span class="badge bg-secondary">{{ $rule['output'] }}</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    </div>
</div>

<!-- Agregasi & Defuzzifikasi -->
<div class="card mb-3">
    <div class="card-header"><strong>3. Agregasi & Defuzzifikasi (Centroid/COG)</strong></div>
    <div class="card-body">
        <div class="row">
            <div class="col-12 col-md-6 mb-3 mb-md-0">
                <h6>Agregasi Output (Max per Himpunan):</h6>
                <div class="table-responsive">
                <table class="table table-sm table-bordered mb-0">
                    <thead class="table-light"><tr><th>Himpunan Output</th><th>Max μ</th><th>Titik Tengah</th><th>μ × y</th></tr></thead>
                    <tbody>
                        @php
                            $titikTengah = ['Tidak Lulus' => 25, 'Perlu Perbaikan' => 50, 'Lulus' => 75, 'Sangat Lulus' => 95];
                        @endphp
                        @foreach($hasil['aggregated_output'] as $himpunan => $strength)
                        <tr class="{{ $strength > 0 ? 'table-warning' : '' }}">
                            <td>{{ $himpunan }}</td>
                            <td><strong>{{ round($strength, 4) }}</strong></td>
                            <td>{{ $titikTengah[$himpunan] }}</td>
                            <td>{{ round($strength * $titikTengah[$himpunan], 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <h6>Perhitungan Centroid (COG):</h6>
                @php
                    $numerator = 0;
                    $denominator = 0;
                    foreach ($hasil['aggregated_output'] as $h => $s) {
                        $numerator += $s * $titikTengah[$h];
                        $denominator += $s;
                    }
                @endphp
                <div class="alert alert-light border">
                    <p class="mb-1">COG = Σ(μ(y<sub>i</sub>) × y<sub>i</sub>) / Σ(μ(y<sub>i</sub>))</p>
                    <p class="mb-1">COG = {{ round($numerator, 2) }} / {{ round($denominator, 4) }}</p>
                    <h4 class="text-primary">COG = {{ number_format($hasil['hasil_fuzzy'], 2) }}</h4>
                </div>
                <div class="text-center mt-3">
                    <h5>Kategori: </h5>
                    @switch($hasil['kategori'])
                        @case('Sangat Lulus')
                            <span class="badge bg-success fs-4">Sangat Lulus</span>
                            @break
                        @case('Lulus')
                            <span class="badge bg-primary fs-4">Lulus</span>
                            @break
                        @case('Perlu Perbaikan')
                            <span class="badge bg-warning text-dark fs-4">Perlu Perbaikan</span>
                            @break
                        @case('Tidak Lulus')
                            <span class="badge bg-danger fs-4">Tidak Lulus</span>
                            @break
                    @endswitch
                </div>
            </div>
        </div>
    </div>
</div>

<a href="{{ route('fuzzy.index') }}" class="btn btn-secondary">Kembali</a>

@endsection
