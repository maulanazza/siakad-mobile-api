@extends('layouts.app')
@section('content')

<h2>Data Absensi</h2>

@if(in_array(auth()->user()->role, ['admin', 'dosen']))
<a href="/absensi/create" class="btn btn-primary mb-3">Input Absensi</a>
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
            <th>Tanggal</th>
            <th>Status</th>
            @if(in_array(auth()->user()->role, ['admin', 'dosen']))
            <th>Aksi</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @foreach($absensis as $a)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $a->krs?->mahasiswa?->nama ?? '-' }}</td>
            <td>{{ $a->krs?->jadwalKuliah?->mataKuliah?->nama_matkul ?? '-' }}</td>
            <td>{{ $a->tanggal }}</td>
            <td>
                @php
                    $badge = match($a->status_kehadiran) {
                        'Hadir' => 'success',
                        'Izin'  => 'info',
                        'Sakit' => 'warning',
                        default => 'danger'
                    };
                @endphp
                <span class="badge bg-{{ $badge }}">{{ $a->status_kehadiran }}</span>
            </td>
            @if(in_array(auth()->user()->role, ['admin', 'dosen']))
            <td>
                <a href="/absensi/{{ $a->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
                <form action="/absensi/{{ $a->id }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus absensi ini?')">Hapus</button>
                </form>
            </td>
            @endif
        </tr>
        @endforeach
    </tbody>
</table>
</div>

@endsection