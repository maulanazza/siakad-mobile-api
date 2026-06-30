@extends('layouts.app')
@section('content')

<h2>Input Nilai</h2>

<form action="/nilai" method="POST">
    @csrf
    <div class="mb-3">
        <label>KRS (Mahasiswa - Matkul)</label>
        <select name="krs_id" class="form-control" required>
            @foreach($krsList as $k)
            <option value="{{ $k->id }}">
                {{ $k->mahasiswa->nama ?? '' }} - {{ $k->jadwalKuliah->mataKuliah->nama_matkul ?? '' }}
            </option>
            @endforeach
        </select> 
    </div>
    <div class="mb-3">
        <label>Nilai Tugas (0-100)</label>
        <input type="number" name="tugas" class="form-control" min="0" max="100" required>
    </div>
    <div class="mb-3">
        <label>Nilai UTS (0-100)</label>
        <input type="number" name="uts" class="form-control" min="0" max="100" required>
    </div>
    <div class="mb-3">
        <label>Nilai UAS (0-100)</label>
        <input type="number" name="uas" class="form-control" min="0" max="100" required>
    </div>
    <p class="text-muted">Nilai Akhir = (Tugas × 30%) + (UTS × 30%) + (UAS × 40%)</p>
    <button class="btn btn-success">Simpan</button>
    <a href="/nilai" class="btn btn-secondary">Batal</a>
</form>

@endsection