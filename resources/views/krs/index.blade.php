@extends('layouts.app')
@section('content')

<h2>Data KRS</h2>

@if(in_array(auth()->user()->role, ['admin', 'dosen']))
<a href="/krs/create" class="btn btn-primary mb-3">Tambah KRS</a>
@endif

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="table-responsive">
<table class="table table-bordered table-striped mb-0">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Mahasiswa</th>
            <th>Mata Kuliah</th>
            <th>Dosen</th>
            <th>Semester</th>
            <th>Tahun Ajaran</th>
            @if(in_array(auth()->user()->role, ['admin', 'dosen']))
            <th>Aksi</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @foreach($krsList as $k)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $k->mahasiswa->nama ?? '-' }}</td>
            <td>{{ $k->jadwalKuliah->mataKuliah->nama_matkul ?? '-' }}</td>
            <td>{{ $k->jadwalKuliah->dosen->nama_dosen ?? '-' }}</td>
            <td>{{ $k->semester }}</td>
            <td>{{ $k->tahun_ajaran }}</td>
            @if(in_array(auth()->user()->role, ['admin', 'dosen']))
            <td>
                <a href="/krs/{{ $k->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
                <form action="/krs/{{ $k->id }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus KRS ini?')">Hapus</button>
                </form>
            </td>
            @endif
        </tr>
        @endforeach
    </tbody>
</table>
</div>

@endsection