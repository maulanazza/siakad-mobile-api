@extends('layouts.app')
@section('content')
<h2>Edit Absensi</h2>
<form action="/absensi/{{ $absensi->id }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>KRS (Mahasiswa - Matkul)</label>
        <select name="krs_id" class="form-control" required>
            @foreach($krsList as $k)
            <option value="{{ $k->id }}" {{ $absensi->krs_id == $k->id ? 'selected' : '' }}>
                {{ $k->mahasiswa->nama ?? '' }} - {{ $k->jadwalKuliah->mataKuliah->nama_matkul ?? '' }}
            </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Tanggal</label>
        <input type="date" name="tanggal" class="form-control" value="{{ $absensi->tanggal }}" required>
    </div>
    <div class="mb-3">
        <label>Status Kehadiran</label>
        <select name="status_kehadiran" class="form-control" required>
            <option value="Hadir"  {{ $absensi->status_kehadiran == 'Hadir'  ? 'selected' : '' }}>Hadir</option>
            <option value="Izin"   {{ $absensi->status_kehadiran == 'Izin'   ? 'selected' : '' }}>Izin</option>
            <option value="Sakit"  {{ $absensi->status_kehadiran == 'Sakit'  ? 'selected' : '' }}>Sakit</option>
            <option value="Alpa"   {{ $absensi->status_kehadiran == 'Alpa'   ? 'selected' : '' }}>Alpa</option>
        </select>
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="/absensi" class="btn btn-secondary">Batal</a>
</form>
@endsection