@extends('layouts.app')
@section('content')
<h2>Input Absensi</h2>
<form action="/absensi" method="POST">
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
    <div class="mb-3"><label>Tanggal</label><input type="date" name="tanggal" class="form-control" required></div>
    <div class="mb-3">
        <label>Status Kehadiran</label>
        <select name="status_kehadiran" class="form-control" required>
            <option value="Hadir">Hadir</option>
            <option value="Izin">Izin</option>
            <option value="Sakit">Sakit</option>
            <option value="Alpa">Alpa</option>
        </select>
    </div>
    <button class="btn btn-success">Simpan</button>
    <a href="/absensi" class="btn btn-secondary">Batal</a>
</form>
@endsection
