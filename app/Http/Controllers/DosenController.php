<?php
namespace App\Http\Controllers;
use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    private function cekRole(array $roles)
    {
        if (!auth()->check() || !in_array(auth()->user()->role, $roles)) {
            abort(403, 'Akses ditolak.');
        }
    }

    public function index()
    {
        $this->cekRole(['admin', 'operator']);
        $dosens = Dosen::all();
        return view('dosen.index', compact('dosens'));
    }

    public function create()
    {
        $this->cekRole(['admin', 'operator']);
        return view('dosen.create');
    }

    public function store(Request $request)
    {
        $this->cekRole(['admin', 'operator']);
        $request->validate([
            'nama_dosen'    => 'required',
            'nidn'          => 'required|unique:dosens',
            'program_studi' => 'required',
        ]);
        Dosen::create($request->all());
        return redirect('/dosen')->with('success', 'Data dosen berhasil ditambahkan');
    }

    public function edit($id)
    {
        $this->cekRole(['admin', 'operator']);
        $dosen = Dosen::findOrFail($id);
        return view('dosen.edit', compact('dosen'));
    }

    public function update(Request $request, $id)
    {
        $this->cekRole(['admin', 'operator']);

        // ignore NIDN milik dosen yang sedang diedit
        $request->validate([
            'nama_dosen'    => 'required',
            'nidn'          => 'required|unique:dosens,nidn,' . $id,
            'program_studi' => 'required',
        ]);

        Dosen::findOrFail($id)->update([
            'nama_dosen'    => $request->nama_dosen,
            'nidn'          => $request->nidn,
            'program_studi' => $request->program_studi,
        ]);

        return redirect('/dosen')->with('success', 'Data dosen berhasil diupdate');
    }

    public function destroy($id)
    {
        $this->cekRole(['admin', 'operator']);
        $dosen = Dosen::findOrFail($id);

        foreach ($dosen->jadwalKuliahs as $jadwal) {
            foreach ($jadwal->krs as $krs) {
                $krs->absensis()->delete();
                $krs->nilai()->delete();
            }
            $jadwal->krs()->delete();
        }
        $dosen->jadwalKuliahs()->delete();

        $dosen->delete();
        return redirect('/dosen')->with('success', 'Data dosen berhasil dihapus');
    }
}