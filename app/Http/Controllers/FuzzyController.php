<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\FuzzyResult;
use App\Services\FuzzyService;

class FuzzyController extends Controller
{
    private FuzzyService $fuzzyService;

    public function __construct(FuzzyService $fuzzyService)
    {
        $this->fuzzyService = $fuzzyService;
    }

    private function cekRole(array $roles): void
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
            $results = $mahasiswa
                ? FuzzyResult::where('mahasiswa_id', $mahasiswa->id)
                    ->with('mahasiswa')
                    ->latest()
                    ->get()
                : collect();
        } else {
            $results = FuzzyResult::with('mahasiswa')->latest()->get();
        }

        $chartLabels = $results->pluck('mahasiswa.nama')->map(fn($n) => substr($n ?? '-', 0, 12))->toArray();
        $chartScores = $results->pluck('hasil_fuzzy')->toArray();
        $chartKehadiran = $results->pluck('kehadiran')->toArray();
        $chartTugas = $results->pluck('nilai_tugas')->toArray();
        $chartDiskusi = $results->pluck('keaktifan_diskusi')->toArray();

        $kategoriCount = [
            'Sangat Lulus'   => $results->where('kategori', 'Sangat Lulus')->count(),
            'Lulus'          => $results->where('kategori', 'Lulus')->count(),
            'Perlu Perbaikan'=> $results->where('kategori', 'Perlu Perbaikan')->count(),
            'Tidak Lulus'    => $results->where('kategori', 'Tidak Lulus')->count(),
        ];

        $rata2 = $results->count() > 0
            ? round($results->avg('hasil_fuzzy'), 2)
            : 0;

        return view('fuzzy.index', compact(
            'results', 'chartLabels', 'chartScores',
            'chartKehadiran', 'chartTugas', 'chartDiskusi',
            'kategoriCount', 'rata2'
        ));
    }

    public function info()
    {
        $this->cekRole(['admin', 'operator', 'dosen', 'mahasiswa']);
        return view('fuzzy.info');
    }

    public function create()
    {
        $this->cekRole(['admin', 'operator', 'dosen']);
        $mahasiswaList = Mahasiswa::orderBy('nim')->get();
        return view('fuzzy.create', compact('mahasiswaList'));
    }

    public function store(Request $request)
    {
        $this->cekRole(['admin', 'operator', 'dosen']);
        $request->validate([
            'mahasiswa_id'       => 'required|exists:mahasiswa,id',
            'kehadiran'          => 'required|numeric|min:0|max:100',
            'nilai_tugas'        => 'required|numeric|min:0|max:100',
            'keaktifan_diskusi'  => 'required|numeric|min:0|max:100',
        ]);

        $hasil = $this->fuzzyService->hitung(
            $request->kehadiran,
            $request->nilai_tugas,
            $request->keaktifan_diskusi
        );

        FuzzyResult::create([
            'mahasiswa_id'       => $request->mahasiswa_id,
            'kehadiran'          => $hasil['input']['kehadiran'],
            'nilai_tugas'        => $hasil['input']['nilai_tugas'],
            'keaktifan_diskusi'  => $hasil['input']['keaktifan_diskusi'],
            'hasil_fuzzy'        => $hasil['hasil_fuzzy'],
            'kategori'           => $hasil['kategori'],
        ]);

        return redirect()->route('fuzzy.show-detail', ['id' => FuzzyResult::latest()->first()->id])
            ->with('success', 'Perhitungan fuzzy berhasil!')
            ->with('hasil', $hasil);
    }

    public function showDetail($id)
    {
        $this->cekRole(['admin', 'operator', 'dosen', 'mahasiswa']);
        $result = FuzzyResult::with('mahasiswa')->findOrFail($id);

        $hasil = $this->fuzzyService->hitung(
            $result->kehadiran,
            $result->nilai_tugas,
            $result->keaktifan_diskusi
        );

        return view('fuzzy.show', compact('result', 'hasil'));
    }

    public function destroy($id)
    {
        $this->cekRole(['admin', 'operator']);
        FuzzyResult::findOrFail($id)->delete();
        return redirect()->route('fuzzy.index')->with('success', 'Data fuzzy berhasil dihapus.');
    }
}
