@extends('layouts.app')
@section('content')
<h2>Jadwal Kuliah</h2>
@if(in_array(auth()->user()->role, ['admin', 'dosen']))
<a href="/jadwal/create" class="btn btn-primary mb-3">Tambah Jadwal</a>
@endif
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr><th>No</th><th>Mata Kuliah</th><th>Dosen</th><th>Ruangan</th><th>Hari</th><th>Jam</th>
        @if(auth()->user()->role === 'admin')<th>Aksi</th>@endif</tr>
    </thead>
    <tbody>
        @foreach($jadwals as $j)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $j->mataKuliah->nama_matkul ?? '-' }}</td>
            <td>{{ $j->dosen->nama_dosen ?? '-' }}</td>
            <td>{{ $j->ruangan->nama_ruangan ?? '-' }}</td>
            <td>{{ $j->hari }}</td>
            <td>{{ $j->jam_mulai }} - {{ $j->jam_selesai }}</td>
            @if(auth()->user()->role === 'admin')
            <td>
                <form action="/jadwal/{{ $j->id }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
            @endif
        </tr>
        @endforeach
    </tbody>
</table>
@endsection