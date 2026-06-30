@extends('layouts.app')
@section('content')
<h2>Edit Dosen</h2>
<form action="/dosen/{{ $dosen->id }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3"><label>Nama Dosen</label><input type="text" name="nama_dosen" class="form-control" value="{{ $dosen->nama_dosen }}" required></div>
    <div class="mb-3"><label>NIDN</label><input type="text" name="nidn" class="form-control" value="{{ $dosen->nidn }}" required></div>
    <div class="mb-3"><label>Program Studi</label><input type="text" name="program_studi" class="form-control" value="{{ $dosen->program_studi }}" required></div>
    <button class="btn btn-primary">Update</button>
    <a href="/dosen" class="btn btn-secondary">Batal</a>
</form>
@endsection