@extends('layouts.app')
@section('content')
<h2>Dashboard</h2>
<p>Selamat datang, <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->role }})</p>

<div class="row mt-3">
    @if(auth()->user()->role === 'admin')
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Mahasiswa</h5>
                    <h2>{{ $data['total_mahasiswa'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Dosen</h5>
                    <h2>{{ $data['total_dosen'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Mata Kuliah</h5>
                    <h2>{{ $data['total_matkul'] }}</h2>
                </div>
            </div>
        </div>
    @elseif(auth()->user()->role === 'mahasiswa')
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">KRS Saya</div>
                <div class="card-body">
                    @if($data['krs']->isEmpty())
                        <p>Belum ada KRS terdaftar.</p>
                    @else
                    <table class="table table-bordered table-responsive mb-0">
                            <thead><tr><th>Mata Kuliah</th><th>Semester</th><th>Tahun Ajaran</th></tr></thead>
                            <tbody>
                                @foreach($data['krs'] as $k)
                                <tr>
                                    <td>{{ $k->jadwalKuliah->mataKuliah->nama_matkul ?? '-' }}</td>
                                    <td>{{ $k->semester }}</td>
                                    <td>{{ $k->tahun_ajaran }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    @else
        <div class="col-md-12">
            <div class="alert alert-info">Selamat datang di Sistem Informasi Akademik.</div>
        </div>
    @endif
</div>
@endsection