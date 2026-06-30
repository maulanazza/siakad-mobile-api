@extends('layouts.app')
@section('content')
<h2>Tambah Mata Kuliah</h2>
<form action="/matkul" method="POST">
    @csrf
    <div class="mb-3"><label>Kode Matkul</label><input type="text" name="kode_matkul" class="form-control" required></div>
    <div class="mb-3"><label>Nama Matkul</label><input type="text" name="nama_matkul" class="form-control" required></div>
    <div class="mb-3"><label>SKS</label><input type="number" name="sks" class="form-control" required></div>
    <div class="mb-3"><label>Semester</label><input type="number" name="semester" class="form-control" required></div>
    <button class="btn btn-success">Simpan</button>
    <a href="/matkul" class="btn btn-secondary">Batal</a>
</form>
@endsection