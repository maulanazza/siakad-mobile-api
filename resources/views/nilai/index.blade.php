@extends('layouts.app')
@section('content')

<h2>Data Nilai</h2>

@if(in_array(auth()->user()->role, ['admin', 'dosen']))
<a href="/nilai/create" class="btn btn-primary mb-3">Input Nilai</a>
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
            <th>Tugas</th>
            <th>UTS</th>
            <th>UAS</th>
            <th>Nilai Akhir</th>
            <th>Grade</th>
            @if(in_array(auth()->user()->role, ['admin', 'dosen']))
            <th>Aksi</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @foreach($nilais as $n)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $n->krs?->mahasiswa?->nama ?? '-' }}</td>
            <td>{{ $n->krs?->jadwalKuliah?->mataKuliah?->nama_matkul ?? '-' }}</td>
            <td>{{ $n->tugas }}</td>
            <td>{{ $n->uts }}</td>
            <td>{{ $n->uas }}</td>
            <td>{{ number_format($n->nilai_akhir, 2) }}</td>
            <td><span class="badge bg-primary">{{ $n->grade }}</span></td>
            @if(in_array(auth()->user()->role, ['admin', 'dosen']))
            <td>
                <a href="/nilai/{{ $n->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
                <form action="/nilai/{{ $n->id }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus nilai ini?')">Hapus</button>
                </form>
            </td>
            @endif
        </tr>
        @endforeach
    </tbody>
</table>
</div>

@endsection