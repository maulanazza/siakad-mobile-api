@extends('layouts.app')
@section('content')

<h2>Tambah Ruangan</h2>

<form action="/ruangan" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nama Ruangan</label>
        <input type="text" name="nama_ruangan" class="form-control" placeholder="Contoh: Ruang A101" required>
    </div>
    <div class="mb-3">
        <label>Kapasitas</label>
        <input type="number" name="kapasitas" class="form-control" placeholder="Contoh: 40" required>
    </div>
    <button class="btn btn-success">Simpan</button>
    <a href="/ruangan" class="btn btn-secondary">Batal</a>
</form>

@endsection