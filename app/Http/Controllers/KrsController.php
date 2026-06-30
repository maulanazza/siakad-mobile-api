<?php
namespace App\Http\Controllers;
use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\JadwalKuliah;
use Illuminate\Http\Request;

class KrsController extends Controller
{
    private function cekRole(array $roles)
    {
        if (!auth()->check() || !in_array(auth()->user()->role, $roles)) {
            abort(403, 'Akses ditolak.');
        }
    }

    public function index()
    {
        $this->cekRole(['admin', 'operator', 'dosen', 'mahasiswa']);
        $user = auth()->user();
        if ($user->role === 'mahasiswa') {
            $mahasiswa = Mahasiswa::where('user_id', $user->id)->first();
            $krsList   = $mahasiswa
                ? Krs::where('mahasiswa_id', $mahasiswa->id)->with('jadwalKuliah.mataKuliah', 'jadwalKuliah.dosen')->get()
                : collect();
        } else {
            $krsList = Krs::with('mahasiswa', 'jadwalKuliah.mataKuliah', 'jadwalKuliah.dosen')->get();
        }
        return view('krs.index', compact('krsList'));
    }

    public function create()
    {
        $this->cekRole(['admin', 'dosen']);
        $mahasiswaList = Mahasiswa::all();
        $jadwals       = JadwalKuliah::with('mataKuliah', 'dosen')->get();
        return view('krs.create', compact('mahasiswaList', 'jadwals'));
    }

    public function store(Request $request)
    {
        $this->cekRole(['admin', 'dosen']);
        $request->validate([
            'mahasiswa_id'     => 'required',
            'jadwal_kuliah_id' => 'required',
            'semester'         => 'required',
            'tahun_ajaran'     => 'required',
        ]);
        Krs::create($request->all());
        return redirect('/krs')->with('success', 'KRS berhasil ditambahkan');
    }

    public function edit($id)
    {
        $this->cekRole(['admin', 'dosen']);
        $krs           = Krs::findOrFail($id);
        $mahasiswaList = Mahasiswa::all();
        $jadwals       = JadwalKuliah::with('mataKuliah', 'dosen')->get();
        return view('krs.edit', compact('krs', 'mahasiswaList', 'jadwals'));
    }

    public function update(Request $request, $id)
    {
        $this->cekRole(['admin', 'dosen']);
        $request->validate([
            'mahasiswa_id'     => 'required',
            'jadwal_kuliah_id' => 'required',
            'semester'         => 'required',
            'tahun_ajaran'     => 'required',
        ]);
        Krs::findOrFail($id)->update($request->all());
        return redirect('/krs')->with('success', 'KRS berhasil diupdate');
    }

    public function destroy($id)
    {
        $this->cekRole(['admin', 'dosen']);
        $krs = Krs::findOrFail($id);
        $krs->absensis()->delete();
        $krs->nilai()->delete();
        $krs->delete();
        return redirect('/krs')->with('success', 'KRS berhasil dihapus');
    }
}