<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNilaiRequest;
use App\Http\Requests\UpdateNilaiRequest;
use App\Http\Resources\NilaiResource;
use App\Models\Nilai;
use Illuminate\Http\Response;

class NilaiController extends Controller
{
    public function index()
    {
        $nilais = Nilai::with(['krs.mahasiswa', 'krs.jadwalKuliah.mataKuliah'])->paginate(10);

        return NilaiResource::collection($nilais);
    }

    public function store(StoreNilaiRequest $request)
    {
        $data = $request->validated();
        $na = ($data['tugas'] * 0.3) + ($data['uts'] * 0.3) + ($data['uas'] * 0.4);
        $data['nilai_akhir'] = $na;
        $data['grade'] = match (true) {
            $na >= 85 => 'A',
            $na >= 75 => 'B',
            $na >= 65 => 'C',
            $na >= 55 => 'D',
            default => 'E',
        };

        $nilai = Nilai::create($data);

        return new NilaiResource($nilai->load(['krs.mahasiswa', 'krs.jadwalKuliah.mataKuliah']));
    }

    public function show(Nilai $nilai)
    {
        $nilai->load(['krs.mahasiswa', 'krs.jadwalKuliah.mataKuliah']);

        return new NilaiResource($nilai);
    }

    public function update(UpdateNilaiRequest $request, Nilai $nilai)
    {
        $data = $request->validated();

        if (isset($data['tugas'], $data['uts'], $data['uas'])) {
            $na = ($data['tugas'] * 0.3) + ($data['uts'] * 0.3) + ($data['uas'] * 0.4);
            $data['nilai_akhir'] = $na;
            $data['grade'] = match (true) {
                $na >= 85 => 'A',
                $na >= 75 => 'B',
                $na >= 65 => 'C',
                $na >= 55 => 'D',
                default => 'E',
            };
        } elseif (isset($data['tugas']) || isset($data['uts']) || isset($data['uas'])) {
            $tugas = $data['tugas'] ?? $nilai->tugas;
            $uts = $data['uts'] ?? $nilai->uts;
            $uas = $data['uas'] ?? $nilai->uas;
            $na = ($tugas * 0.3) + ($uts * 0.3) + ($uas * 0.4);
            $data['nilai_akhir'] = $na;
            $data['grade'] = match (true) {
                $na >= 85 => 'A',
                $na >= 75 => 'B',
                $na >= 65 => 'C',
                $na >= 55 => 'D',
                default => 'E',
            };
        }

        $nilai->update($data);

        return new NilaiResource($nilai->load(['krs.mahasiswa', 'krs.jadwalKuliah.mataKuliah']));
    }

    public function destroy(Nilai $nilai)
    {
        $nilai->delete();

        return response()->json(['message' => 'Nilai berhasil dihapus'], Response::HTTP_OK);
    }
}
