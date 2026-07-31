<?php
namespace App\Http\Controllers;
use App\Models\Ruangan;
use Illuminate\Http\Request;

class RuanganController extends Controller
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
        $ruangans = Ruangan::all();
        return view('ruangan.index', compact('ruangans'));
    }

    public function create()
    {
        $this->cekRole(['admin', 'operator']);
        return view('ruangan.create');
    }

    public function store(Request $request)
    {
        $this->cekRole(['admin', 'operator']);
        $request->validate([
            'nama_ruangan' => 'required',
            'kapasitas'    => 'required|integer',
        ]);
        Ruangan::create($request->all());
        return redirect('/ruangan')->with('success', 'Ruangan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $this->cekRole(['admin', 'operator']);
        $ruangan = Ruangan::findOrFail($id);
        return view('ruangan.edit', compact('ruangan'));
    }

    public function update(Request $request, $id)
    {
        $this->cekRole(['admin', 'operator']);
        $request->validate([
            'nama_ruangan' => 'required',
            'kapasitas'    => 'required|integer',
        ]);
        Ruangan::findOrFail($id)->update($request->all());
        return redirect('/ruangan')->with('success', 'Ruangan berhasil diupdate');
    }

    public function destroy($id)
    {
        $this->cekRole(['admin', 'operator']);
        $ruangan = Ruangan::findOrFail($id);

        foreach ($ruangan->jadwalKuliahs as $jadwal) {
            foreach ($jadwal->krs as $krs) {
                $krs->absensis()->delete();
                $krs->nilai()->delete();
            }
            $jadwal->krs()->delete();
        }
        $ruangan->jadwalKuliahs()->delete();

        $ruangan->delete();
        return redirect('/ruangan')->with('success', 'Ruangan berhasil dihapus');
    }
}