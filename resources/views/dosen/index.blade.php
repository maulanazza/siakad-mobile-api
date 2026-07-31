@extends('layouts.app')
@section('content')
<h2>Data Dosen</h2>
<a href="/dosen/create" class="btn btn-primary mb-3">Tambah Dosen</a>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="table-responsive">
<table class="table table-bordered table-striped mb-0">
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
                @if(in_array(auth()->user()->role, ['admin', 'operator']))
                <form action="/dosen/{{ $d->id }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>
@endsection