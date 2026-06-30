@extends('layouts.app')
@section('content')
<h2>Edit KRS</h2>
<form action="/krs/{{ $krs->id }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Mahasiswa</label>
        <select name="mahasiswa_id" class="form-control" required>
            @foreach($mahasiswaList as $m)
            <option value="{{ $m->id }}" {{ $krs->mahasiswa_id == $m->id ? 'selected' : '' }}>
                {{ $m->nim }} - {{ $m->nama }}
            </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Jadwal Kuliah</label>
        <select name="jadwal_kuliah_id" class="form-control" required>
            @foreach($jadwals as $j)
            <option value="{{ $j->id }}" {{ $krs->jadwal_kuliah_id == $j->id ? 'selected' : '' }}>
                {{ $j->mataKuliah->nama_matkul ?? '' }} - {{ $j->dosen->nama_dosen ?? '' }} ({{ $j->hari }})
            </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Semester</label>
        <input type="text" name="semester" class="form-control" value="{{ $krs->semester }}" required>
    </div>
    <div class="mb-3">
        <label>Tahun Ajaran</label>
        <input type="text" name="tahun_ajaran" class="form-control" value="{{ $krs->tahun_ajaran }}" required>
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="/krs" class="btn btn-secondary">Batal</a>
</form>
@endsection