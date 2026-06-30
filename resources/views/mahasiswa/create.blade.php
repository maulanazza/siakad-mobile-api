@extends('layouts.app')

@section('content')

<h2 class="mb-4">Tambah Data Mahasiswa</h2>

<form action="{{ route('mahasiswa.store') }}" method="POST">

    @csrf

    <div class="mb-3">
        <label>NIM</label>
        <input type="text" name="nim" class="form-control">
    </div>

    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control">
    </div>

    <div class="mb-3">
        <label>Tempat Lahir</label>
        <input type="text" name="tempat_lahir" class="form-control">
    </div>

    <div class="mb-3">
        <label>Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" class="form-control">
    </div>

    <div class="mb-3">
        <label>Jenis Kelamin</label>

        <select name="jenis_kelamin" class="form-control">
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Alamat</label>
        <input type="text" name="alamat" class="form-control">
    </div>

    <div class="mb-3">
        <label>No HP</label>
        <input type="text" name="no_hp" class="form-control">
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control">
    </div>

    <div class="mb-3">
        <label>Prodi</label>
        <input type="text" name="prodi" class="form-control">
    </div>

    <div class="mb-3">
        <label>Fakultas</label>
        <input type="text" name="fakultas" class="form-control">
    </div>

    <div class="mb-3">
        <label>Angkatan</label>
        <input type="text" name="angkatan" class="form-control">
    </div>

    <div class="mb-3">
        <label>Agama</label>
        <input type="text" name="agama" class="form-control">
    </div>

    <div class="mb-3">
        <label>Status</label>
        <input type="text" name="status" class="form-control">
    </div>

    <div class="mb-3">
        <label>Nama Ayah</label>
        <input type="text" name="nama_ayah" class="form-control">
    </div>

    <div class="mb-3">
        <label>Nama Ibu</label>
        <input type="text" name="nama_ibu" class="form-control">
    </div>

    <div class="mb-3">

        <label>Role</label>

        <select name="role" class="form-control">

            <option value="Admin">Admin</option>
            <option value="Operator">Operator</option>
            <option value="Mahasiswa">Mahasiswa</option>

        </select>

    </div>

    <button class="btn btn-success">
        Simpan
    </button>

</form>

@endsection