@extends('layouts.app')
@section('content')
<h2>Data Dosen</h2>
<a href="/dosen/create" class="btn btn-primary mb-3">Tambah Dosen</a>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr><th>No</th><th>Nama Dosen</th><th>NIDN</th><th>Prodi</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        @foreach($dosens as $d)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $d->nama_dosen }}</td>
            <td>{{ $d->nidn }}</td>
            <td>{{ $d->program_studi }}</td>
            <td>
                <a href="/dosen/{{ $d->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
                <form action="/dosen/{{ $d->id }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection