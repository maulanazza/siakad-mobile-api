<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAbsensiRequest;
use App\Http\Requests\UpdateAbsensiRequest;
use App\Http\Resources\AbsensiResource;
use App\Models\Absensi;
use Illuminate\Http\Response;

class AbsensiController extends Controller
{
    public function index()
    {
        $absensis = Absensi::with(['krs.mahasiswa', 'krs.jadwalKuliah.mataKuliah'])->paginate(10);

        return AbsensiResource::collection($absensis);
    }

    public function store(StoreAbsensiRequest $request)
    {
        $absensi = Absensi::create($request->validated());

        return new AbsensiResource($absensi->load(['krs.mahasiswa', 'krs.jadwalKuliah.mataKuliah']));
    }

    public function show(Absensi $absensi)
    {
        $absensi->load(['krs.mahasiswa', 'krs.jadwalKuliah.mataKuliah']);

        return new AbsensiResource($absensi);
    }

    public function update(UpdateAbsensiRequest $request, Absensi $absensi)
    {
        $absensi->update($request->validated());

        return new AbsensiResource($absensi->load(['krs.mahasiswa', 'krs.jadwalKuliah.mataKuliah']));
    }

    public function destroy(Absensi $absensi)
    {
        $absensi->delete();

        return response()->json(['message' => 'Absensi berhasil dihapus'], Response::HTTP_OK);
    }
}
