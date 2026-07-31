<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDosenRequest;
use App\Http\Requests\UpdateDosenRequest;
use App\Http\Resources\DosenResource;
use App\Models\Dosen;
use Illuminate\Http\Response;

class DosenController extends Controller
{
    public function index()
    {
        $dosens = Dosen::paginate(10);

        return DosenResource::collection($dosens);
    }

    public function store(StoreDosenRequest $request)
    {
        $dosen = Dosen::create($request->validated());

        return new DosenResource($dosen);
    }

    public function show(Dosen $dosen)
    {
        return new DosenResource($dosen);
    }

    public function update(UpdateDosenRequest $request, Dosen $dosen)
    {
        $dosen->update($request->validated());

        return new DosenResource($dosen);
    }

    public function destroy(Dosen $dosen)
    {
        $dosen->delete();

        return response()->json(['message' => 'Dosen berhasil dihapus'], Response::HTTP_OK);
    }
}
