<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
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
        $mahasiswa = Mahasiswa::all();
        return view('mahasiswa.index', compact('mahasiswa'));
    }

    public function create()
    {
        $this->cekRole(['admin', 'operator']);
        return view('mahasiswa.create');
    }

    public function store(Request $request)
    {
        $this->cekRole(['admin', 'operator']);
        Mahasiswa::create([
            'nim'           => $request->nim,
            'nama'          => $request->nama,
            'tempat_lahir'  => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat'        => $request->alamat,
            'no_hp'         => $request->no_hp,
            'email'         => $request->email,
            'prodi'         => $request->prodi,
            'fakultas'      => $request->fakultas,
            'angkatan'      => $request->angkatan,
            'agama'         => $request->agama,
            'status'        => $request->status,
            'nama_ayah'     => $request->nama_ayah,
            'nama_ibu'      => $request->nama_ibu,
            'role'          => $request->role,
        ]);
        return redirect('/mahasiswa')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $this->cekRole(['admin', 'operator']);
        $mahasiswa = Mahasiswa::findOrFail($id);
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, $id)
    {
        $this->cekRole(['admin', 'operator']);
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->update([
            'nim'           => $request->nim,
            'nama'          => $request->nama,
            'tempat_lahir'  => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat'        => $request->alamat,
            'no_hp'         => $request->no_hp,
            'email'         => $request->email,
            'prodi'         => $request->prodi,
            'fakultas'      => $request->fakultas,
            'angkatan'      => $request->angkatan,
            'agama'         => $request->agama,
            'status'        => $request->status,
            'nama_ayah'     => $request->nama_ayah,
            'nama_ibu'      => $request->nama_ibu,
            'role'          => $request->role,
        ]);
        return redirect('/mahasiswa')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $this->cekRole(['admin']);
        $mahasiswa = Mahasiswa::findOrFail($id);

        \App\Models\FuzzyResult::where('mahasiswa_id', $mahasiswa->id)->delete();

        foreach ($mahasiswa->krs as $krs) {
            $krs->absensis()->delete();
            $krs->nilai()->delete();
        }
        $mahasiswa->krs()->delete();

        $mahasiswa->delete();

        return redirect('/mahasiswa')->with('success', 'Data berhasil dihapus');
    }
}