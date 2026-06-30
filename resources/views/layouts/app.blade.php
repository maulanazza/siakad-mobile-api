<!DOCTYPE html>
<html>
<head>
    <title>Sistem Akademik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="/dashboard">Sistem Akademik</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                @auth
                    <li class="nav-item"><a class="nav-link" href="/dashboard">Dashboard</a></li>

                    {{-- ADMIN: akses semua --}}
                    @if(auth()->user()->role === 'admin')
                        <li class="nav-item"><a class="nav-link" href="/mahasiswa">Mahasiswa</a></li>
                        <li class="nav-item"><a class="nav-link" href="/dosen">Dosen</a></li>
                        <li class="nav-item"><a class="nav-link" href="/matkul">Mata Kuliah</a></li>
                        <li class="nav-item"><a class="nav-link" href="/ruangan">Ruangan</a></li>
                        <li class="nav-item"><a class="nav-link" href="/jadwal">Jadwal</a></li>
                        <li class="nav-item"><a class="nav-link" href="/krs">KRS</a></li>
                        <li class="nav-item"><a class="nav-link" href="/absensi">Absensi</a></li>
                        <li class="nav-item"><a class="nav-link" href="/nilai">Nilai</a></li>

                    {{-- OPERATOR: data master + lihat krs, absensi, nilai --}}
                    @elseif(auth()->user()->role === 'operator')
                        <li class="nav-item"><a class="nav-link" href="/mahasiswa">Mahasiswa</a></li>
                        <li class="nav-item"><a class="nav-link" href="/dosen">Dosen</a></li>
                        <li class="nav-item"><a class="nav-link" href="/matkul">Mata Kuliah</a></li>
                        <li class="nav-item"><a class="nav-link" href="/ruangan">Ruangan</a></li>
                        <li class="nav-item"><a class="nav-link" href="/krs">KRS</a></li>
                        <li class="nav-item"><a class="nav-link" href="/absensi">Absensi</a></li>
                        <li class="nav-item"><a class="nav-link" href="/nilai">Nilai</a></li>

                    {{-- DOSEN: jadwal, krs, absensi, nilai --}}
                    @elseif(auth()->user()->role === 'dosen')
                        <li class="nav-item"><a class="nav-link" href="/jadwal">Jadwal</a></li>
                        <li class="nav-item"><a class="nav-link" href="/krs">KRS</a></li>
                        <li class="nav-item"><a class="nav-link" href="/absensi">Absensi</a></li>
                        <li class="nav-item"><a class="nav-link" href="/nilai">Nilai</a></li>

                    {{-- MAHASISWA: lihat saja --}}
                    @elseif(auth()->user()->role === 'mahasiswa')
                        <li class="nav-item"><a class="nav-link" href="/jadwal">Jadwal</a></li>
                        <li class="nav-item"><a class="nav-link" href="/krs">KRS Saya</a></li>
                        <li class="nav-item"><a class="nav-link" href="/absensi">Absensi Saya</a></li>
                        <li class="nav-item"><a class="nav-link" href="/nilai">Nilai Saya</a></li>
                    @endif
                @endauth
            </ul>
            @auth
            <span class="navbar-text text-white me-3">
                {{ auth()->user()->name }}
                <span class="badge bg-secondary">{{ auth()->user()->role }}</span>
            </span>
            <form method="POST" action="/logout">
                @csrf
                <button class="btn btn-outline-light btn-sm">Logout</button>
            </form>
            @endauth
        </div>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>