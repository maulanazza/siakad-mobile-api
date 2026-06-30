<?php
namespace App\Http\Controllers;
use App\Models\Nilai;
use App\Models\Krs;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class NilaiController extends Controller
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
            $nilais    = Nilai::whereIn('krs_id', $krsIds)->with('krs.mahasiswa', 'krs.jadwalKuliah.mataKuliah')->get();
        } else {
            $nilais = Nilai::with('krs.mahasiswa', 'krs.jadwalKuliah.mataKuliah')->get();
        }
        return view('nilai.index', compact('nilais'));
    }

    public function create()
    {
        $this->cekRole(['admin', 'dosen']);
        $krsList = Krs::with('mahasiswa', 'jadwalKuliah.mataKuliah')->get();
        return view('nilai.create', compact('krsList'));
    }

    public function store(Request $request)
    {
        $this->cekRole(['admin', 'dosen']);
        $request->validate([
            'krs_id' => 'required',
            'tugas'  => 'required|numeric',
            'uts'    => 'required|numeric',
            'uas'    => 'required|numeric',
        ]);
        $na    = ($request->tugas * 0.3) + ($request->uts * 0.3) + ($request->uas * 0.4);
        $grade = match(true) {
            $na >= 85 => 'A',
            $na >= 75 => 'B',
            $na >= 65 => 'C',
            $na >= 55 => 'D',
            default   => 'E',
        };
        Nilai::create([
            'krs_id'      => $request->krs_id,
            'tugas'       => $request->tugas,
            'uts'         => $request->uts,
            'uas'         => $request->uas,
            'nilai_akhir' => $na,
            'grade'       => $grade,
        ]);
        return redirect('/nilai')->with('success', 'Nilai berhasil disimpan');
    }

    public function edit($id)
    {
        $this->cekRole(['admin', 'dosen']);
        $nilai   = Nilai::findOrFail($id);
        $krsList = Krs::with('mahasiswa', 'jadwalKuliah.mataKuliah')->get();
        return view('nilai.edit', compact('nilai', 'krsList'));
    }

    public function update(Request $request, $id)
    {
        $this->cekRole(['admin', 'dosen']);
        $request->validate([
            'tugas' => 'required|numeric',
            'uts'   => 'required|numeric',
            'uas'   => 'required|numeric',
        ]);
        $na    = ($request->tugas * 0.3) + ($request->uts * 0.3) + ($request->uas * 0.4);
        $grade = match(true) {
            $na >= 85 => 'A',
            $na >= 75 => 'B',
            $na >= 65 => 'C',
            $na >= 55 => 'D',
            default   => 'E',
        };
        Nilai::findOrFail($id)->update([
            'tugas'       => $request->tugas,
            'uts'         => $request->uts,
            'uas'         => $request->uas,
            'nilai_akhir' => $na,
            'grade'       => $grade,
        ]);
        return redirect('/nilai')->with('success', 'Nilai berhasil diupdate');
    }

    public function destroy($id)
    {
        $this->cekRole(['admin', 'dosen']);
        Nilai::findOrFail($id)->delete();
        return redirect('/nilai')->with('success', 'Nilai berhasil dihapus');
    }
}