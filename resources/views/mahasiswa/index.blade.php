@extends('layouts.app')

@section('content')

<h2 class="mb-4">Data Mahasiswa</h2>

<a href="{{ route('mahasiswa.create') }}" class="btn btn-primary mb-3">
    Tambah Data
</a>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="table-responsive">
<table class="table table-bordered table-striped mb-0">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Prodi</th>
            <th>Fakultas</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($mahasiswa as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->nim }}</td>
            <td>{{ $item->nama }}</td>
            <td>{{ $item->prodi }}</td>
            <td>{{ $item->fakultas }}</td>
            <td>{{ $item->role }}</td>
            <td>
                <a href="{{ route('mahasiswa.edit', $item->id) }}" class="btn btn-warning btn-sm">
                    Edit
                </a>

                @if(auth()->user()->role === 'admin')
                <form action="{{ route('mahasiswa.destroy', $item->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data {{ $item->nama }}?')">
                        Hapus
                    </button>
                </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>

@endsection