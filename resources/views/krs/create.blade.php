@extends('layouts.app')
@section('content')
<h2>Tambah KRS</h2>
<form action="/krs" method="POST">
    @csrf
    <div class="mb-3">
        <label>Mahasiswa</label>
        <select name="mahasiswa_id" class="form-control" required>
            @foreach($mahasiswaList as $m)
            <option value="{{ $m->id }}">
                {{ $m->nim }} - {{ $m->nama }}
            </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Jadwal Kuliah</label>
        <select name="jadwal_kuliah_id" class="form-control" required>
            @foreach($jadwals as $j)
            <option value="{{ $j->id }}">
                {{ $j->mataKuliah->nama_matkul ?? '' }} - {{ $j->dosen->nama_dosen ?? '' }} ({{ $j->hari }})
            </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3"><label>Semester</label><input type="text" name="semester" class="form-control" required></div>
    <div class="mb-3"><label>Tahun Ajaran</label><input type="text" name="tahun_ajaran" class="form-control" required></div>
    <button class="btn btn-primary">Simpan</button>
    <a href="/krs" class="btn btn-secondary">Batal</a>
</form>
@endsection
