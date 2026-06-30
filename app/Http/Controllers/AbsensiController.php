<?php
namespace App\Http\Controllers;
use App\Models\Absensi;
use App\Models\Krs;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class AbsensiController extends Controller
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
            $krsIds    = $mahasiswa ? Krs::where('mahasiswa_id', $mahasiswa->id)->pluck('id') : collect();
            $absensis  = Absensi::whereIn('krs_id', $krsIds)->with('krs.mahasiswa', 'krs.jadwalKuliah.mataKuliah')->get();
        } else {
            $absensis = Absensi::with('krs.mahasiswa', 'krs.jadwalKuliah.mataKuliah')->get();
        }
        return view('absensi.index', compact('absensis'));
    }

    public function create()
    {
        $this->cekRole(['admin', 'dosen']);
        $krsList = Krs::with('mahasiswa', 'jadwalKuliah.mataKuliah')->get();
        return view('absensi.create', compact('krsList'));
    }

    public function store(Request $request)
    {
        $this->cekRole(['admin', 'dosen']);
        $request->validate([
            'krs_id'           => 'required',
            'tanggal'          => 'required|date',
            'status_kehadiran' => 'required',
        ]);
        Absensi::create($request->all());
        return redirect('/absensi')->with('success', 'Absensi berhasil disimpan');
    }

    public function edit($id)
    {
        $this->cekRole(['admin', 'dosen']);
        $absensi = Absensi::findOrFail($id);
        $krsList = Krs::with('mahasiswa', 'jadwalKuliah.mataKuliah')->get();
        return view('absensi.edit', compact('absensi', 'krsList'));
    }

    public function update(Request $request, $id)
    {
        $this->cekRole(['admin', 'dosen']);
        $request->validate([
            'krs_id'           => 'required',
            'tanggal'          => 'required|date',
            'status_kehadiran' => 'required',
        ]);
        Absensi::findOrFail($id)->update($request->all());
        return redirect('/absensi')->with('success', 'Absensi berhasil diupdate');
    }

    public function destroy($id)
    {
        $this->cekRole(['admin', 'dosen']);
        Absensi::findOrFail($id)->delete();
        return redirect('/absensi')->with('success', 'Absensi berhasil dihapus');
    }
}