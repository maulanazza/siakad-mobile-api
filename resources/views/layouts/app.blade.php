<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#212529">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <title>Sistem Informasi Akademik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }

        .navbar { box-shadow: 0 2px 8px rgba(0,0,0,.15); }
        .navbar-brand { font-weight: 700; letter-spacing: 1px; }

        .table-responsive { border-radius: .5rem; }

        .btn-sm { padding: .25rem .5rem; font-size: .78rem; }

        .card { border: none; box-shadow: 0 2px 6px rgba(0,0,0,.08); border-radius: .5rem; }

        .card-body h2 { margin-bottom: 0; }

        .alert { border-radius: .5rem; }

        @media (max-width: 575.98px) {
            .container { padding-left: 12px; padding-right: 12px; }
            h2 { font-size: 1.25rem; }
            h5 { font-size: 1rem; }
            .table { font-size: .85rem; }
            .table td, .table th { padding: .4rem .35rem; white-space: nowrap; }
            .btn-sm { font-size: .72rem; padding: .2rem .4rem; }
            .card-body h2 { font-size: 1.5rem; }
            .navbar-nav { padding: .5rem 0; }
            .navbar-nav .nav-link { padding: .45rem 0; }
        }

        @media (min-width: 576px) and (max-width: 767.98px) {
            .table td, .table th { padding: .45rem .5rem; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-sm navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="/dashboard">
            <i class="bi bi-mortarboard-fill me-1"></i>SI Akademik
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                @if(auth()->user()->role === 'admin')
                    <li class="nav-item"><a class="nav-link" href="/mahasiswa"><i class="bi bi-people-fill me-1"></i>Mahasiswa</a></li>
                    <li class="nav-item"><a class="nav-link" href="/dosen"><i class="bi bi-person-badge me-1"></i>Dosen</a></li>
                    <li class="nav-item"><a class="nav-link" href="/matkul"><i class="bi bi-book me-1"></i>Mata Kuliah</a></li>
                    <li class="nav-item"><a class="nav-link" href="/ruangan"><i class="bi bi-building me-1"></i>Ruangan</a></li>
                    <li class="nav-item"><a class="nav-link" href="/jadwal"><i class="bi bi-calendar-week me-1"></i>Jadwal</a></li>
                    <li class="nav-item"><a class="nav-link" href="/krs"><i class="bi bi-clipboard-data me-1"></i>KRS</a></li>
                    <li class="nav-item"><a class="nav-link" href="/absensi"><i class="bi bi-check2-square me-1"></i>Absensi</a></li>
                    <li class="nav-item"><a class="nav-link" href="/nilai"><i class="bi bi-bar-chart me-1"></i>Nilai</a></li>
                    <li class="nav-item"><a class="nav-link" href="/fuzzy"><i class="bi bi-cpu me-1"></i>Fuzzy</a></li>
                    <li class="nav-item"><a class="nav-link" href="/fuzzy/info"><i class="bi bi-info-circle me-1"></i>Info Fuzzy</a></li>

                @elseif(auth()->user()->role === 'operator')
                    <li class="nav-item"><a class="nav-link" href="/mahasiswa"><i class="bi bi-people-fill me-1"></i>Mahasiswa</a></li>
                    <li class="nav-item"><a class="nav-link" href="/dosen"><i class="bi bi-person-badge me-1"></i>Dosen</a></li>
                    <li class="nav-item"><a class="nav-link" href="/matkul"><i class="bi bi-book me-1"></i>Mata Kuliah</a></li>
                    <li class="nav-item"><a class="nav-link" href="/ruangan"><i class="bi bi-building me-1"></i>Ruangan</a></li>
                    <li class="nav-item"><a class="nav-link" href="/jadwal"><i class="bi bi-calendar-week me-1"></i>Jadwal</a></li>
                    <li class="nav-item"><a class="nav-link" href="/krs"><i class="bi bi-clipboard-data me-1"></i>KRS</a></li>
                    <li class="nav-item"><a class="nav-link" href="/absensi"><i class="bi bi-check2-square me-1"></i>Absensi</a></li>
                    <li class="nav-item"><a class="nav-link" href="/nilai"><i class="bi bi-bar-chart me-1"></i>Nilai</a></li>
                    <li class="nav-item"><a class="nav-link" href="/fuzzy"><i class="bi bi-cpu me-1"></i>Fuzzy</a></li>
                    <li class="nav-item"><a class="nav-link" href="/fuzzy/info"><i class="bi bi-info-circle me-1"></i>Info Fuzzy</a></li>

                @elseif(auth()->user()->role === 'dosen')
                    <li class="nav-item"><a class="nav-link" href="/jadwal"><i class="bi bi-calendar-week me-1"></i>Jadwal</a></li>
                    <li class="nav-item"><a class="nav-link" href="/krs"><i class="bi bi-clipboard-data me-1"></i>KRS</a></li>
                    <li class="nav-item"><a class="nav-link" href="/absensi"><i class="bi bi-check2-square me-1"></i>Absensi</a></li>
                    <li class="nav-item"><a class="nav-link" href="/nilai"><i class="bi bi-bar-chart me-1"></i>Nilai</a></li>
                    <li class="nav-item"><a class="nav-link" href="/fuzzy"><i class="bi bi-cpu me-1"></i>Fuzzy</a></li>
                    <li class="nav-item"><a class="nav-link" href="/fuzzy/info"><i class="bi bi-info-circle me-1"></i>Info Fuzzy</a></li>

                @elseif(auth()->user()->role === 'mahasiswa')
                    <li class="nav-item"><a class="nav-link" href="/jadwal"><i class="bi bi-calendar-week me-1"></i>Jadwal</a></li>
                    <li class="nav-item"><a class="nav-link" href="/krs"><i class="bi bi-clipboard-data me-1"></i>KRS Saya</a></li>
                    <li class="nav-item"><a class="nav-link" href="/absensi"><i class="bi bi-check2-square me-1"></i>Absensi Saya</a></li>
                    <li class="nav-item"><a class="nav-link" href="/nilai"><i class="bi bi-bar-chart me-1"></i>Nilai Saya</a></li>
                    <li class="nav-item"><a class="nav-link" href="/fuzzy"><i class="bi bi-cpu me-1"></i>Fuzzy</a></li>
                    <li class="nav-item"><a class="nav-link" href="/fuzzy/info"><i class="bi bi-info-circle me-1"></i>Info Fuzzy</a></li>
                @endif
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item">
                    <span class="nav-link text-light"><i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}</span>
                </li>
                <li class="nav-item">
                    <form action="/logout" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-outline-light btn-sm nav-link"><i class="bi bi-box-arrow-right me-1"></i>Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
