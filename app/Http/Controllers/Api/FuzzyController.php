<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FuzzyResult;
use App\Models\Mahasiswa;
use App\Services\FuzzyService;
use Illuminate\Http\Request;

class FuzzyController extends Controller
{
    private FuzzyService $fuzzyService;

    public function __construct(FuzzyService $fuzzyService)
    {
        $this->fuzzyService = $fuzzyService;
    }

    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'mahasiswa') {
            $mahasiswa = Mahasiswa::where('user_id', $user->id)->first();
            $results = $mahasiswa
                ? FuzzyResult::where('mahasiswa_id', $mahasiswa->id)->with('mahasiswa')->latest()->get()
                : collect();
        } else {
            $results = FuzzyResult::with('mahasiswa')->latest()->get();
        }

        return response()->json(['data' => $results]);
    }

    public function info()
    {
        return response()->json([
            'info' => 'Fuzzy Logic menggunakan Metode Mamdani dengan 3 variabel input: Kehadiran, Nilai Tugas, dan Keaktifan Diskusi. Output berupa prediksi kelulusan mahasiswa.',
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'mahasiswa_id'      => 'required|exists:mahasiswa,id',
            'kehadiran'         => 'required|numeric|min:0|max:100',
            'nilai_tugas'       => 'required|numeric|min:0|max:100',
            'keaktifan_diskusi' => 'required|numeric|min:0|max:100',
        ]);

        $hasil = $this->fuzzyService->hitung(
            $request->kehadiran,
            $request->nilai_tugas,
            $request->keaktifan_diskusi
        );

        $result = FuzzyResult::create([
            'mahasiswa_id'      => $request->mahasiswa_id,
            'kehadiran'         => $hasil['input']['kehadiran'],
            'nilai_tugas'       => $hasil['input']['nilai_tugas'],
            'keaktifan_diskusi' => $hasil['input']['keaktifan_diskusi'],
            'hasil_fuzzy'       => $hasil['hasil_fuzzy'],
            'kategori'          => $hasil['kategori'],
        ]);

        return response()->json(['data' => $result->load('mahasiswa')], 201);
    }

    public function show($id)
    {
        $result = FuzzyResult::with('mahasiswa')->findOrFail($id);

        $hasil = $this->fuzzyService->hitung(
            $result->kehadiran,
            $result->nilai_tugas,
            $result->keaktifan_diskusi
        );

        return response()->json(['data' => $result, 'detail' => $hasil]);
    }

    public function destroy($id)
    {
        FuzzyResult::findOrFail($id)->delete();
        return response()->json(['message' => 'Data fuzzy berhasil dihapus']);
    }
}
