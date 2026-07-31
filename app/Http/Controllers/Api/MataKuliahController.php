<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMataKuliahRequest;
use App\Http\Requests\UpdateMataKuliahRequest;
use App\Http\Resources\MataKuliahResource;
use App\Models\MataKuliah;
use Illuminate\Http\Response;

class MataKuliahController extends Controller
{
    public function index()
    {
        $mataKuliah = MataKuliah::paginate(10);

        return MataKuliahResource::collection($mataKuliah);
    }

    public function store(StoreMataKuliahRequest $request)
    {
        $mataKuliah = MataKuliah::create($request->validated());

        return new MataKuliahResource($mataKuliah);
    }

    public function show(MataKuliah $mataKuliah)
    {
        return new MataKuliahResource($mataKuliah);
    }

    public function update(UpdateMataKuliahRequest $request, MataKuliah $mataKuliah)
    {
        $mataKuliah->update($request->validated());

        return new MataKuliahResource($mataKuliah);
    }

    public function destroy(MataKuliah $mataKuliah)
    {
        $mataKuliah->delete();

        return response()->json(['message' => 'Mata kuliah berhasil dihapus'], Response::HTTP_OK);
    }
}
