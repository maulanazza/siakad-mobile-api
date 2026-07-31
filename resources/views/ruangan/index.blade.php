@extends('layouts.app')
@section('content')

<h2>Data Ruangan</h2>
<a href="/ruangan/create" class="btn btn-primary mb-3">Tambah Ruangan</a>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="table-responsive">
<table class="table table-bordered table-striped mb-0">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama Ruangan</th>
            <th>Kapasitas</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($ruangans as $r)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $r->nama_ruangan }}</td>
            <td>{{ $r->kapasitas }} orang</td>
            <td>
                <a href="/ruangan/{{ $r->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
                @if(in_array(auth()->user()->role, ['admin', 'operator']))
                <form action="/ruangan/{{ $r->id }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus ruangan ini?')">Hapus</button>
                </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>

@endsection