@extends('layouts.app')

@section('content')

<h2 class="mb-4">Edit Data Mahasiswa</h2>

<form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="row">

        <div class="col-md-6 mb-3">
            <label>NIM</label>
            <input type="text" name="nim" class="form-control" value="{{ $mahasiswa->nim }}">
        </div>

        <div class="col-md-6 mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ $mahasiswa->nama }}">
        </div>

        <div class="col-md-6 mb-3">
            <label>Tempat Lahir</label>
            <input type="text" name="tempat_lahir" class="form-control" value="{{ $mahasiswa->tempat_lahir }}">
        </div>

        <div class="col-md-6 mb-3">
            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" class="form-control" value="{{ $mahasiswa->tanggal_lahir }}">
        </div>

        <div class="col-md-6 mb-3">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-control">

                <option value="Laki-laki"
                    {{ $mahasiswa->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>
                    Laki-laki
                </option>

                <option value="Perempuan"
                    {{ $mahasiswa->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>
                    Perempuan
                </option>

            </select>
        </div>

        <div class="col-md-6 mb-3">
            <label>No HP</label>
            <input type="text" name="no_hp" class="form-control" value="{{ $mahasiswa->no_hp }}">
        </div>

        <div class="col-md-6 mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $mahasiswa->email }}">
        </div>

        <div class="col-md-6 mb-3">
            <label>Prodi</label>
            <input type="text" name="prodi" class="form-control" value="{{ $mahasiswa->prodi }}">
        </div>

        <div class="col-md-6 mb-3">
            <label>Fakultas</label>
            <input type="text" name="fakultas" class="form-control" value="{{ $mahasiswa->fakultas }}">
        </div>

        <div class="col-md-6 mb-3">
            <label>Angkatan</label>
            <input type="text" name="angkatan" class="form-control" value="{{ $mahasiswa->angkatan }}">
        </div>

        <div class="col-md-6 mb-3">
            <label>Agama</label>
            <input type="text" name="agama" class="form-control" value="{{ $mahasiswa->agama }}">
        </div>

        <div class="col-md-6 mb-3">
            <label>Status</label>
            <input type="text" name="status" class="form-control" value="{{ $mahasiswa->status }}">
        </div>

        <div class="col-md-6 mb-3">
            <label>Nama Ayah</label>
            <input type="text" name="nama_ayah" class="form-control" value="{{ $mahasiswa->nama_ayah }}">
        </div>

        <div class="col-md-6 mb-3">
            <label>Nama Ibu</label>
            <input type="text" name="nama_ibu" class="form-control" value="{{ $mahasiswa->nama_ibu }}">
        </div>

        <div class="col-md-12 mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control">{{ $mahasiswa->alamat }}</textarea>
        </div>

    </div>

    <div class="col-md-6 mb-3">

    <label>Role</label>

    <select name="role" class="form-control">

        <option value="Admin"
            {{ $mahasiswa->role == 'Admin' ? 'selected' : '' }}>
            Admin
        </option>

        <option value="Operator"
            {{ $mahasiswa->role == 'Operator' ? 'selected' : '' }}>
            Operator
        </option>

        <option value="Mahasiswa"
            {{ $mahasiswa->role == 'Mahasiswa' ? 'selected' : '' }}>
            Mahasiswa
        </option>

    </select>

</div>

    <button type="submit" class="btn btn-primary">
        Update
    </button>

</form>

@endsection