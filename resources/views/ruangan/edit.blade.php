@extends('layouts.app')
@section('content')

<h2>Edit Ruangan</h2>

<form action="/ruangan/{{ $ruangan->id }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nama Ruangan</label>
        <input type="text" name="nama_ruangan" class="form-control" value="{{ $ruangan->nama_ruangan }}" required>
    </div>
    <div class="mb-3">
        <label>Kapasitas</label>
        <input type="number" name="kapasitas" class="form-control" value="{{ $ruangan->kapasitas }}" required>
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="/ruangan" class="btn btn-secondary">Batal</a>
</form>

@endsection