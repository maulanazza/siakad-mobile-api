<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKrsRequest;
use App\Http\Requests\UpdateKrsRequest;
use App\Http\Resources\KrsResource;
use App\Models\Krs;
use Illuminate\Http\Response;

class KrsController extends Controller
{
    public function index()
    {
        $krsList = Krs::with(['mahasiswa', 'jadwalKuliah.mataKuliah', 'jadwalKuliah.dosen'])->paginate(10);

        return KrsResource::collection($krsList);
    }

    public function store(StoreKrsRequest $request)
    {
        $krs = Krs::create($request->validated());

        return new KrsResource($krs->load(['mahasiswa', 'jadwalKuliah.mataKuliah', 'jadwalKuliah.dosen']));
    }

    public function show(Krs $krs)
    {
        $krs->load(['mahasiswa', 'jadwalKuliah.mataKuliah', 'jadwalKuliah.dosen']);

        return new KrsResource($krs);
    }

    public function update(UpdateKrsRequest $request, Krs $krs)
    {
        $krs->update($request->validated());

        return new KrsResource($krs->load(['mahasiswa', 'jadwalKuliah.mataKuliah', 'jadwalKuliah.dosen']));
    }

    public function destroy(Krs $krs)
    {
        $krs->absensis()->delete();
        $krs->nilai()->delete();
        $krs->delete();

        return response()->json(['message' => 'KRS berhasil dihapus'], Response::HTTP_OK);
    }
}
