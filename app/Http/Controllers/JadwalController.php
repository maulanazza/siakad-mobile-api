<?php
namespace App\Http\Controllers;
use App\Models\JadwalKuliah;
use App\Models\MataKuliah;
use App\Models\Dosen;
use App\Models\Ruangan;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    private function cekRole(array $roles)
    {
        if (!auth()->check() || !in_array(auth()->user()->role, $roles)) {
            abort(403, 'Akses ditolak.');
        }
    }

    public function index()
    {
        $this->cekRole(['admin', 'dosen', 'mahasiswa']);
        $jadwals = JadwalKuliah::with(['mataKuliah', 'dosen', 'ruangan'])->get();
        return view('jadwal.index', compact('jadwals'));
    }

    public function create()
    {
        $this->cekRole(['admin', 'dosen']);
        $matkulList = MataKuliah::all();
        $dosens     = Dosen::all();
        $ruangans   = Ruangan::all();
        return view('jadwal.create', compact('matkulList', 'dosens', 'ruangans'));
    }

    public function store(Request $request)
    {
        $this->cekRole(['admin', 'dosen']);
        $request->validate([
            'mata_kuliah_id' => 'required',
            'dosen_id'       => 'required',
            'ruangan_id'     => 'required',
            'hari'           => 'required',
            'jam_mulai'      => 'required',
            'jam_selesai'    => 'required',
        ]);
        JadwalKuliah::create($request->all());
        return redirect('/jadwal')->with('success', 'Jadwal berhasil ditambahkan');
    }

    public function destroy($id)
    {
        $this->cekRole(['admin', 'dosen']);
        $jadwal = JadwalKuliah::findOrFail($id);

        foreach ($jadwal->krs as $krs) {
            $krs->absensis()->delete();
            $krs->nilai()->delete();
        }
        $jadwal->krs()->delete();

        $jadwal->delete();
        return redirect('/jadwal')->with('success', 'Jadwal berhasil dihapus');
    }
}