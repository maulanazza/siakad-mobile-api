@extends('layouts.app')
@section('content')
<h2>Edit Nilai</h2>
<form action="/nilai/{{ $nilai->id }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Mahasiswa - Mata Kuliah</label>
        <input type="text" class="form-control" value="{{ $nilai->krs->mahasiswa->nama ?? '' }} - {{ $nilai->krs->jadwalKuliah->mataKuliah->nama_matkul ?? '' }}" disabled>
    </div>
    <div class="mb-3">
        <label>Nilai Tugas</label>
        <input type="number" name="tugas" class="form-control" value="{{ $nilai->tugas }}" min="0" max="100" required>
    </div>
    <div class="mb-3">
        <label>Nilai UTS</label>
        <input type="number" name="uts" class="form-control" value="{{ $nilai->uts }}" min="0" max="100" required>
    </div>
    <div class="mb-3">
        <label>Nilai UAS</label>
        <input type="number" name="uas" class="form-control" value="{{ $nilai->uas }}" min="0" max="100" required>
    </div>
    <p class="text-muted">Nilai Akhir = (Tugas × 30%) + (UTS × 30%) + (UAS × 40%)</p>
    <button class="btn btn-primary">Update</button>
    <a href="/nilai" class="btn btn-secondary">Batal</a>
</form>
@endsection