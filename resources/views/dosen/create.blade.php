@extends('layouts.app')
@section('content')
<h2>Tambah Dosen</h2>
<form action="/dosen" method="POST">
    @csrf
    <div class="mb-3"><label>Nama Dosen</label><input type="text" name="nama_dosen" class="form-control" required></div>
    <div class="mb-3"><label>NIDN</label><input type="text" name="nidn" class="form-control" required></div>
    <div class="mb-3"><label>Program Studi</label><input type="text" name="program_studi" class="form-control" required></div>
    <button class="btn btn-success">Simpan</button>
    <a href="/dosen" class="btn btn-secondary">Batal</a>
</form>
@endsection