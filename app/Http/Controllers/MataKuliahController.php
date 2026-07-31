<?php
namespace App\Http\Controllers;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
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
        $matkulList = MataKuliah::all();
        return view('matkul.index', compact('matkulList'));
    }

    public function create()
    {
        $this->cekRole(['admin', 'operator']);
        return view('matkul.create');
    }

    public function store(Request $request)
    {
        $this->cekRole(['admin', 'operator']);
        $request->validate([
            'kode_matkul' => 'required|unique:mata_kuliahs',
            'nama_matkul' => 'required',
            'sks'         => 'required|integer',
            'semester'    => 'required|integer',
        ]);
        MataKuliah::create($request->all());
        return redirect('/matkul')->with('success', 'Mata kuliah berhasil ditambahkan');
    }

    public function edit($id)
    {
        $this->cekRole(['admin', 'operator']);
        $matkul = MataKuliah::findOrFail($id);
        return view('matkul.edit', compact('matkul'));
    }

    public function update(Request $request, $id)
    {
        $this->cekRole(['admin', 'operator']);
        MataKuliah::findOrFail($id)->update($request->all());
        return redirect('/matkul')->with('success', 'Mata kuliah berhasil diupdate');
    }

    public function destroy($id)
    {
        $this->cekRole(['admin', 'operator']);
        $matkul = MataKuliah::findOrFail($id);

        foreach ($matkul->jadwalKuliahs as $jadwal) {
            foreach ($jadwal->krs as $krs) {
                $krs->absensis()->delete();
                $krs->nilai()->delete();
            }
            $jadwal->krs()->delete();
        }
        $matkul->jadwalKuliahs()->delete();

        $matkul->delete();
        return redirect('/matkul')->with('success', 'Mata kuliah berhasil dihapus');
    }
}