@extends('layouts.app')
@section('content')
<h2>Tambah Jadwal Kuliah</h2>
<form action="/jadwal" method="POST">
    @csrf
    <div class="mb-3">
        <label>Mata Kuliah</label>
        <select name="mata_kuliah_id" class="form-control" required>
            @foreach($matkulList as $m)<option value="{{ $m->id }}">{{ $m->nama_matkul }}</option>@endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Dosen</label>
        <select name="dosen_id" class="form-control" required>
            @foreach($dosens as $d)<option value="{{ $d->id }}">{{ $d->nama_dosen }}</option>@endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Ruangan</label>
        <select name="ruangan_id" class="form-control" required>
            @foreach($ruangans as $r)<option value="{{ $r->id }}">{{ $r->nama_ruangan }}</option>@endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Hari</label>
        <select name="hari" class="form-control" required>
            @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $h)
            <option value="{{ $h }}">{{ $h }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3"><label>Jam Mulai</label><input type="time" name="jam_mulai" class="form-control" required></div>
    <div class="mb-3"><label>Jam Selesai</label><input type="time" name="jam_selesai" class="form-control" required></div>
    <button class="btn btn-success">Simpan</button>
    <a href="/jadwal" class="btn btn-secondary">Batal</a>
</form>
@endsection