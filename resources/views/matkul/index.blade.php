@extends('layouts.app')
@section('content')
<h2>Data Mata Kuliah</h2>
<a href="/matkul/create" class="btn btn-primary mb-3">Tambah Mata Kuliah</a>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="table-responsive">
<table class="table table-bordered table-striped mb-0">
    <thead class="table-dark">
        <tr><th>No</th><th>Kode</th><th>Nama Matkul</th><th>SKS</th><th>Semester</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        @foreach($matkulList as $m)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $m->kode_matkul }}</td>
            <td>{{ $m->nama_matkul }}</td>
            <td>{{ $m->sks }}</td>
            <td>{{ $m->semester }}</td>
            <td>
                <a href="/matkul/{{ $m->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
                @if(in_array(auth()->user()->role, ['admin', 'operator']))
                <form action="/matkul/{{ $m->id }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus mata kuliah ini?')">Hapus</button>
                </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>
@endsection