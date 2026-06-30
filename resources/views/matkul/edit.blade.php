@extends('layouts.app')
@section('content')
<h2>Edit Mata Kuliah</h2>
<form action="/matkul/{{ $matkul->id }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3"><label>Kode Matkul</label><input type="text" name="kode_matkul" class="form-control" value="{{ $matkul->kode_matkul }}" required></div>
    <div class="mb-3"><label>Nama Matkul</label><input type="text" name="nama_matkul" class="form-control" value="{{ $matkul->nama_matkul }}" required></div>
    <div class="mb-3"><label>SKS</label><input type="number" name="sks" class="form-control" value="{{ $matkul->sks }}" required></div>
    <div class="mb-3"><label>Semester</label><input type="number" name="semester" class="form-control" value="{{ $matkul->semester }}" required></div>
    <button class="btn btn-primary">Update</button>
    <a href="/matkul" class="btn btn-secondary">Batal</a>
</form>
@endsection