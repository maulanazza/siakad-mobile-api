@extends('layouts.app')
@section('content')

<h2>Evaluasi Fuzzy - Manajemen Belajar</h2>
<p class="text-muted">Masukkan data mahasiswa untuk prediksi kelulusan mata kuliah.</p>

@if($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach($errors->all() as $e)
        <li>{{ $e }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="card">
    <div class="card-header bg-primary text-white">
        <strong>Form Evaluasi Fuzzy Mamdani</strong>
    </div>
    <div class="card-body">
        <form action="{{ route('fuzzy.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Mahasiswa</label>
                <select name="mahasiswa_id" class="form-select" required>
                    <option value="">-- Pilih Mahasiswa --</option>
                    @foreach($mahasiswaList as $mhs)
                    <option value="{{ $mhs->id }}" {{ old('mahasiswa_id') == $mhs->id ? 'selected' : '' }}>
                        {{ $mhs->nim }} - {{ $mhs->nama }}
                    </option>
                    @endforeach
                </select>
            </div>

            <hr>
            <h5>Variabel Input Fuzzy</h5>

            <div class="mb-3">
                <label class="form-label"><strong>Kehadiran</strong> (0-100%)</label>
                <input type="number" name="kehadiran" class="form-control" min="0" max="100" step="0.1"
                       value="{{ old('kehadiran') }}" required placeholder="Contoh: 85">
                <small class="text-muted">
                    Himpunan: Rendah (0-60), Sedang (20-80), Tinggi (40-100)
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label"><strong>Nilai Tugas</strong> (0-100)</label>
                <input type="number" name="nilai_tugas" class="form-control" min="0" max="100" step="0.1"
                       value="{{ old('nilai_tugas') }}" required placeholder="Contoh: 75">
                <small class="text-muted">
                    Himpunan: Rendah (0-70), Sedang (30-90), Tinggi (50-100)
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label"><strong>Keaktifan Diskusi</strong> (0-100)</label>
                <input type="number" name="keaktifan_diskusi" class="form-control" min="0" max="100" step="0.1"
                       value="{{ old('keaktifan_diskusi') }}" required placeholder="Contoh: 70">
                <small class="text-muted">
                    Himpunan: Rendah (0-55), Sedang (15-85), Tinggi (50-100)
                </small>
            </div>

            <hr>
            <h5>Variabel Output Fuzzy</h5>
            <div class="row">
                <div class="col-12 col-md-6">
                    <div class="card border-info">
                        <div class="card-body text-center">
                            <h6 class="card-title">Skor Evaluasi Kelulusan</h6>
                            <p class="mb-1"><small>Domain: [0 - 100]</small></p>
                            <div class="d-flex justify-content-around mt-2">
                                <span class="badge bg-danger">Tidak Lulus (0-50)</span>
                                <span class="badge bg-warning text-dark">Perlu Perbaikan (20-80)</span>
                                <span class="badge bg-primary">Lulus (50-100)</span>
                                <span class="badge bg-success">Sangat Lulus (70-100)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Hitung Fuzzy</button>
                <a href="{{ route('fuzzy.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>

@endsection
