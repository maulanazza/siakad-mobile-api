<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD Mobile — Sistem Informasi Akademik</title>
    <meta name="description" content="Aplikasi mobile Sistem Informasi Akademik. Kelola KRS, absensi, nilai, dan jadwal kuliah dari genggaman Anda.">
    <style>
        :root {
            --bg: #0b1020;
            --bg-2: #111833;
            --primary: #4da3ff;
            --primary-dark: #2563eb;
            --primary-deep: #1e3a8a;
            --glass: rgba(255, 255, 255, 0.06);
            --glass-border: rgba(255, 255, 255, 0.12);
            --text: #eef2ff;
            --text-muted: #9aa6c7;
            --radius: 20px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* ---------- FLOATING BACKGROUND BLOBS ---------- */
        .blob {
            position: fixed;
            border-radius: 50%;
            filter: blur(90px);
            opacity: 0.45;
            z-index: -1;
            pointer-events: none;
        }
        .blob-1 { width: 480px; height: 480px; background: #1e3a8a; top: -120px; left: -120px; }
        .blob-2 { width: 420px; height: 420px; background: #2563eb; top: 35%; right: -160px; }
        .blob-3 { width: 380px; height: 380px; background: #0ea5e9; bottom: -140px; left: 30%; }

        .container { max-width: 1140px; margin: 0 auto; padding: 0 24px; }
        a { text-decoration: none; color: var(--primary); }

        /* ---------- NAVBAR (GLASS) ---------- */
        nav {
            position: fixed;
            top: 14px; left: 0; right: 0;
            z-index: 100;
            display: flex;
            justify-content: center;
            padding: 0 24px;
        }
        .nav-inner {
            width: 100%;
            max-width: 1140px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 20px;
            background: rgba(17, 24, 51, 0.55);
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }
        .brand { display: flex; align-items: center; gap: 10px; font-weight: 800; font-size: 18px; color: var(--text); }
        .brand-logo {
            width: 38px; height: 38px;
            display: grid; place-items: center;
            background: linear-gradient(135deg, var(--primary-dark), #38bdf8);
            border-radius: 11px;
            font-size: 18px;
            box-shadow: 0 0 20px rgba(56, 189, 248, 0.4);
        }
        .nav-links { display: flex; gap: 28px; align-items: center; }
        .nav-links a { color: var(--text-muted); font-weight: 500; font-size: 15px; transition: color .2s; }
        .nav-links a:hover { color: var(--text); }

        .btn {
            display: inline-block;
            padding: 12px 26px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            border: none;
            transition: transform .15s ease, box-shadow .15s ease, background .2s;
        }
        .btn:hover { transform: translateY(-2px); }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-dark), #38bdf8);
            color: #fff;
            box-shadow: 0 8px 24px rgba(37, 99, 235, 0.45);
        }
        .btn-glass {
            background: var(--glass);
            color: var(--text);
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(10px);
        }
        .btn-download {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, var(--primary-dark), #38bdf8);
            color: #fff;
            padding: 16px 30px;
            border-radius: 14px;
            font-weight: 700;
            font-size: 16px;
            box-shadow: 0 10px 30px rgba(37, 99, 235, 0.5);
        }
        .btn-download small { display: block; font-weight: 500; opacity: .8; font-size: 12px; }

        /* ---------- HERO ---------- */
        .hero { padding: 150px 0 90px; position: relative; }
        .hero-grid {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 48px;
            align-items: center;
        }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(77, 163, 255, 0.12);
            border: 1px solid rgba(77, 163, 255, 0.25);
            color: var(--primary);
            padding: 7px 15px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 22px;
        }
        .hero h1 {
            font-size: 46px;
            line-height: 1.12;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin-bottom: 18px;
        }
        .hero h1 span {
            background: linear-gradient(120deg, #7cc0ff, #38bdf8, #22d3ee);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .hero p { color: var(--text-muted); font-size: 17px; max-width: 520px; margin-bottom: 30px; }
        .hero-cta { display: flex; gap: 14px; flex-wrap: wrap; }
        .hero-note { margin-top: 18px; font-size: 13px; color: var(--text-muted); }

        /* ---------- PHONE (GLASS) ---------- */
        .phone-wrap { display: flex; justify-content: center; }
        .phone {
            width: 280px;
            border-radius: 42px;
            padding: 10px;
            background: linear-gradient(160deg, rgba(255,255,255,0.16), rgba(255,255,255,0.04));
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 40px 80px rgba(2, 6, 23, 0.7), 0 0 60px rgba(37, 99, 235, 0.25);
        }
        .phone-screen {
            background: rgba(11, 16, 32, 0.9);
            border-radius: 33px;
            overflow: hidden;
            height: 560px;
            display: flex;
            flex-direction: column;
        }
        .phone-notch { text-align: center; padding: 9px 0 6px; }
        .phone-notch span {
            display: inline-block; width: 92px; height: 20px;
            background: #000; border-radius: 999px;
        }
        .phone-header {
            background: linear-gradient(135deg, rgba(37,99,235,0.9), rgba(56,189,248,0.85));
            padding: 14px 16px 20px;
            text-align: center;
            color: #fff;
        }
        .phone-avatar {
            width: 46px; height: 46px; border-radius: 50%;
            background: rgba(255,255,255,0.25);
            border: 1px solid rgba(255,255,255,0.4);
            display: grid; place-items: center;
            font-size: 20px; margin: 0 auto 8px;
        }
        .phone-header strong { font-size: 14px; display: block; }
        .phone-header small { font-size: 11px; opacity: .9; }
        .phone-body { padding: 14px 12px; flex: 1; overflow: hidden; }
        .phone-title { font-size: 11px; font-weight: 700; color: var(--text-muted); letter-spacing: 1px; margin-bottom: 10px; }
        .phone-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        .phone-card {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 13px;
            padding: 14px 8px;
            text-align: center;
            backdrop-filter: blur(8px);
        }
        .phone-card .ic {
            width: 34px; height: 34px; border-radius: 10px;
            display: grid; place-items: center; margin: 0 auto 6px; font-size: 16px;
            background: rgba(77,163,255,0.15);
        }
        .phone-card small { font-size: 10px; font-weight: 600; color: var(--text); }

        /* ---------- STATS (GLASS BAR) ---------- */
        .stats { padding: 0 0 20px; }
        .stats-bar {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            padding: 32px 28px;
            background: var(--glass);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            text-align: center;
        }
        .stat h3 {
            font-size: 30px; font-weight: 800;
            background: linear-gradient(120deg, #7cc0ff, #38bdf8);
            -webkit-background-clip: text; background-clip: text; color: transparent;
        }
        .stat p { color: var(--text-muted); font-size: 14px; margin-top: 2px; }

        /* ---------- SECTIONS ---------- */
        .section { padding: 80px 0; }
        .section-head { text-align: center; max-width: 640px; margin: 0 auto 48px; }
        .section-head h2 { font-size: 32px; font-weight: 800; letter-spacing: -0.3px; margin-bottom: 12px; }
        .section-head p { color: var(--text-muted); font-size: 16px; }

        /* GLASS CARDS */
        .glass-card {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            transition: transform .2s ease, border-color .2s ease, background .2s ease;
        }
        .glass-card:hover { transform: translateY(-6px); border-color: rgba(77,163,255,0.4); background: rgba(77,163,255,0.09); }

        .feat-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; }
        .feat-card { padding: 26px 22px; }
        .feat-icon {
            width: 52px; height: 52px;
            border-radius: 14px;
            display: grid; place-items: center;
            font-size: 24px;
            margin-bottom: 16px;
            background: rgba(77,163,255,0.15);
            border: 1px solid rgba(77,163,255,0.25);
        }
        .feat-card h3 { font-size: 17px; margin-bottom: 8px; }
        .feat-card p { font-size: 14px; color: var(--text-muted); }

        .roles-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; }
        .role-card { padding: 26px 22px; text-align: center; }
        .role-card .ic {
            width: 58px; height: 58px; border-radius: 50%;
            display: grid; place-items: center; font-size: 26px;
            margin: 0 auto 14px;
            background: rgba(77,163,255,0.15);
            border: 1px solid rgba(77,163,255,0.25);
        }
        .role-card h3 { font-size: 16px; margin-bottom: 6px; }
        .role-card p { font-size: 13px; color: var(--text-muted); }

        .steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
        .step { position: relative; padding: 30px 26px; }
        .step-num {
            width: 44px; height: 44px;
            background: linear-gradient(135deg, var(--primary-dark), #38bdf8);
            color: #fff; font-weight: 800; font-size: 18px;
            display: grid; place-items: center;
            border-radius: 13px; margin-bottom: 14px;
            box-shadow: 0 6px 18px rgba(37,99,235,0.4);
        }
        .step h3 { font-size: 16px; margin-bottom: 6px; }
        .step p { font-size: 14px; color: var(--text-muted); }

        /* ---------- DOWNLOAD (GLASS PANEL) ---------- */
        .download {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            border-radius: 28px;
            padding: 56px 48px;
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .download::before {
            content: '';
            position: absolute;
            top: -120px; right: -120px;
            width: 320px; height: 320px;
            background: radial-gradient(circle, rgba(56,189,248,0.35), transparent 70%);
            border-radius: 50%;
        }
        .download h2 { font-size: 30px; margin-bottom: 12px; position: relative; }
        .download p { color: var(--text-muted); margin: 0 auto 26px; max-width: 520px; position: relative; }

        /* ---------- FOOTER ---------- */
        footer {
            background: rgba(9, 13, 28, 0.8);
            border-top: 1px solid var(--glass-border);
            padding: 40px 0 28px;
            margin-top: 20px;
        }
        .footer-grid { display: flex; justify-content: space-between; gap: 24px; flex-wrap: wrap; }
        .footer-brand { display: flex; align-items: center; gap: 10px; font-weight: 700; color: #fff; font-size: 17px; }
        .footer-col h4 { color: #fff; margin-bottom: 12px; font-size: 15px; }
        .footer-col ul { list-style: none; }
        .footer-col li { margin-bottom: 8px; font-size: 14px; color: var(--text-muted); }
        .footer-col a { color: var(--text-muted); transition: color .2s; }
        .footer-col a:hover { color: var(--primary); }
        .footer-bottom {
            text-align: center;
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid var(--glass-border);
            font-size: 13px;
            color: var(--text-muted);
        }

        /* ---------- RESPONSIVE ---------- */
        @media (max-width: 900px) {
            .hero-grid { grid-template-columns: 1fr; text-align: center; }
            .hero p { margin-left: auto; margin-right: auto; }
            .hero-cta { justify-content: center; }
            .nav-links { display: none; }
            .stats-bar { grid-template-columns: repeat(2, 1fr); gap: 24px; }
            .feat-grid { grid-template-columns: repeat(2, 1fr); }
            .roles-grid { grid-template-columns: repeat(2, 1fr); }
            .steps { grid-template-columns: 1fr; }
        }
        @media (max-width: 560px) {
            .hero h1 { font-size: 32px; }
            .feat-grid { grid-template-columns: 1fr; }
            .roles-grid { grid-template-columns: 1fr; }
            .download { padding: 40px 22px; }
        }
    </style>
</head>
<body>

<div class="blob blob-1"></div>
<div class="blob blob-2"></div>
<div class="blob blob-3"></div>

<!-- NAVBAR -->
<nav>
    <div class="nav-inner">
        <a href="#top" class="brand">
            <span class="brand-logo">🎓</span>
            SIAKAD&nbsp;Mobile
        </a>
        <div class="nav-links">
            <a href="#fitur">Fitur</a>
            <a href="#siapa">Untuk Siapa</a>
            <a href="#cara">Cara Pakai</a>
            <a href="#unduh" class="btn btn-primary">Unduh APK</a>
        </div>
    </div>
</nav>

<!-- HERO -->
<header class="hero" id="top">
    <div class="container hero-grid">
        <div>
            <span class="badge">🚀 Aplikasi Akademik Modern</span>
            <h1>Sistem Informasi Akademik<br><span>di Genggaman Anda</span></h1>
            <p>
                Kelola kartu rencana studi (KRS), absensi, nilai, dan jadwal kuliah
                dengan cepat dan mudah melalui aplikasi mobile SIAKAD.
            </p>
            <div class="hero-cta">
                <a href="#unduh" class="btn btn-primary">📥 Unduh Sekarang</a>
                <a href="/login" class="btn btn-glass">Masuk Web</a>
            </div>
            <p class="hero-note">✓ Gratis &nbsp;✓ Tanpa registrasi &nbsp;✓ Mendukung semua role</p>
        </div>
        <div class="phone-wrap">
            <div class="phone">
                <div class="phone-screen">
                    <div class="phone-notch"><span></span></div>
                    <div class="phone-header">
                        <div class="phone-avatar">👤</div>
                        <strong>Akmal Maulana</strong>
                        <small>21081010101 • Fakultas Teknik</small>
                    </div>
                    <div class="phone-body">
                        <div class="phone-title">LAYANAN AKADEMIK</div>
                        <div class="phone-grid">
                            <div class="phone-card"><div class="ic">📋</div><small>KRS</small></div>
                            <div class="phone-card"><div class="ic">✅</div><small>Absensi</small></div>
                            <div class="phone-card"><div class="ic">📊</div><small>Nilai</small></div>
                            <div class="phone-card"><div class="ic">📅</div><small>Jadwal</small></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- STATS -->
<div class="stats">
    <div class="container">
        <div class="stats-bar">
            <div class="stat"><h3>8+</h3><p>Modul Akademik</p></div>
            <div class="stat"><h3>4</h3><p>Role Pengguna</p></div>
            <div class="stat"><h3>100%</h3><p>Data Terintegrasi</p></div>
            <div class="stat"><h3>24/7</h3><p>Akses Online</p></div>
        </div>
    </div>
</div>

<!-- FITUR -->
<section class="section" id="fitur">
    <div class="container">
        <div class="section-head">
            <h2>Fitur Lengkap untuk Dunia Akademik</h2>
            <p>Semua kebutuhan administrasi akademik tersedia dalam satu aplikasi.</p>
        </div>
        <div class="feat-grid">
            <div class="glass-card feat-card">
                <div class="feat-icon">📋</div>
                <h3>Kartu Rencana Studi</h3>
                <p>Buat dan kelola KRS, pilih mata kuliah sesuai jadwal perkuliahan.</p>
            </div>
            <div class="glass-card feat-card">
                <div class="feat-icon">✅</div>
                <h3>Absensi Digital</h3>
                <p>Catat kehadiran mahasiswa per pertemuan dengan status yang jelas.</p>
            </div>
            <div class="glass-card feat-card">
                <div class="feat-icon">📊</div>
                <h3>Nilai Akademik</h3>
                <p>Input nilai angka, huruf, dan bobot dengan tampilan berwarna.</p>
            </div>
            <div class="glass-card feat-card">
                <div class="feat-icon">📅</div>
                <h3>Jadwal Kuliah</h3>
                <p>Lihat jadwal lengkap: mata kuliah, dosen, ruangan, dan jam.</p>
            </div>
            <div class="glass-card feat-card">
                <div class="feat-icon">👩‍🎓</div>
                <h3>Data Mahasiswa</h3>
                <p>Kelola profil mahasiswa, NIM, fakultas, dan program studi.</p>
            </div>
            <div class="glass-card feat-card">
                <div class="feat-icon">👨‍🏫</div>
                <h3>Data Dosen</h3>
                <p>Kelola data dosen beserta NIDN dan program studi.</p>
            </div>
            <div class="glass-card feat-card">
                <div class="feat-icon">🏫</div>
                <h3>Mata Kuliah & Ruangan</h3>
                <p>Kelola daftar mata kuliah, SKS, serta kapasitas ruangan.</p>
            </div>
            <div class="glass-card feat-card">
                <div class="feat-icon">🧠</div>
                <h3>Logika Fuzzy</h3>
                <p>Modul penilaian berbasis logika fuzzy untuk analisis akademik.</p>
            </div>
        </div>
    </div>
</section>

<!-- UNTUK SIAPA -->
<section class="section" id="siapa">
    <div class="container">
        <div class="section-head">
            <h2>Dirancang untuk Semua Role</h2>
            <p>Setiap pengguna mendapatkan pengalaman sesuai perannya masing-masing.</p>
        </div>
        <div class="roles-grid">
            <div class="glass-card role-card">
                <div class="ic">👨‍💼</div>
                <h3>Admin</h3>
                <p>Kontrol penuh seluruh data dan pengaturan sistem.</p>
            </div>
            <div class="glass-card role-card">
                <div class="ic">👨‍🏫</div>
                <h3>Dosen</h3>
                <p>Kelola jadwal, absensi, dan penilaian mahasiswa.</p>
            </div>
            <div class="glass-card role-card">
                <div class="ic">👩‍🎓</div>
                <h3>Mahasiswa</h3>
                <p>Akses KRS, nilai, dan jadwal kuliah pribadi.</p>
            </div>
            <div class="glass-card role-card">
                <div class="ic">🧑‍💼</div>
                <h3>Operator</h3>
                <p>Mengelola data akademik harian kampus.</p>
            </div>
        </div>
    </div>
</section>

<!-- CARA PAKAI -->
<section class="section" id="cara">
    <div class="container">
        <div class="section-head">
            <h2>Cara Menggunakan</h2>
            <p>Mulai gunakan SIAKAD Mobile hanya dalam beberapa langkah.</p>
        </div>
        <div class="steps">
            <div class="glass-card step">
                <div class="step-num">1</div>
                <h3>Unduh Aplikasi</h3>
                <p>Unduh file APK SIAKAD Mobile melalui tombol di bawah.</p>
            </div>
            <div class="glass-card step">
                <div class="step-num">2</div>
                <h3>Instal di HP</h3>
                <p>Izinkan "Instal dari sumber tidak dikenal" lalu instal aplikasinya.</p>
            </div>
            <div class="glass-card step">
                <div class="step-num">3</div>
                <h3>Masuk & Gunakan</h3>
                <p>Login dengan akun akademik Anda dan nikmati semua fiturnya.</p>
            </div>
        </div>
    </div>
</section>

<!-- DOWNLOAD -->
<section class="section" id="unduh">
    <div class="container">
        <div class="download">
            <h2>Unduh Aplikasi SIAKAD Mobile</h2>
            <p>
                Dapatkan aplikasi versi terbaru dalam format APK. Tersedia untuk perangkat
                Android — mudah diinstal dan terhubung langsung dengan server akademik.
            </p>
            <a href="/apk/siakad-mobile-v1.0.0.apk" class="btn-download">
                📲 Unduh APK <small>v1.0.0 • 49 MB • Android</small>
            </a>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="container">
        <div class="footer-grid">
            <div>
                <div class="footer-brand">
                    <span class="brand-logo">🎓</span>
                    SIAKAD&nbsp;Mobile
                </div>
                <p style="margin-top:10px;max-width:300px;font-size:14px;color:var(--text-muted);">
                    Sistem Informasi Akademik berbasis mobile untuk mempermudah
                    pengelolaan kegiatan akademik kampus.
                </p>
            </div>
            <div class="footer-col">
                <h4>Navigasi</h4>
                <ul>
                    <li><a href="#fitur">Fitur</a></li>
                    <li><a href="#siapa">Untuk Siapa</a></li>
                    <li><a href="#cara">Cara Pakai</a></li>
                    <li><a href="#unduh">Unduh</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Kontak</h4>
                <ul>
                    <li>📧 hello@siakad.ac.id</li>
                    <li>📍 Kampus Teknik, Indonesia</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            © {{ date('Y') }} SIAKAD Mobile. Dibuat untuk project akademik.
        </div>
    </div>
</footer>

</body>
</html>
