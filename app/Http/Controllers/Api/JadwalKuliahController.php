<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJadwalKuliahRequest;
use App\Http\Requests\UpdateJadwalKuliahRequest;
use App\Http\Resources\JadwalKuliahResource;
use App\Models\JadwalKuliah;
use Illuminate\Http\Response;

class JadwalKuliahController extends Controller
{
    public function index()
    {
        $jadwals = JadwalKuliah::with(['mataKuliah', 'dosen', 'ruangan'])->paginate(10);

        return JadwalKuliahResource::collection($jadwals);
    }

    public function store(StoreJadwalKuliahRequest $request)
    {
        $jadwal = JadwalKuliah::create($request->validated());

        return new JadwalKuliahResource($jadwal->load(['mataKuliah', 'dosen', 'ruangan']));
    }

    public function show(JadwalKuliah $jadwalKuliah)
    {
        $jadwalKuliah->load(['mataKuliah', 'dosen', 'ruangan']);

        return new JadwalKuliahResource($jadwalKuliah);
    }

    public function update(UpdateJadwalKuliahRequest $request, JadwalKuliah $jadwalKuliah)
    {
        $jadwalKuliah->update($request->validated());

        return new JadwalKuliahResource($jadwalKuliah->load(['mataKuliah', 'dosen', 'ruangan']));
    }

    public function destroy(JadwalKuliah $jadwalKuliah)
    {
        $jadwalKuliah->delete();

        return response()->json(['message' => 'Jadwal kuliah berhasil dihapus'], Response::HTTP_OK);
    }
}
