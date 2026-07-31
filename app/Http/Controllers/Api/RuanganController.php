<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRuanganRequest;
use App\Http\Requests\UpdateRuanganRequest;
use App\Http\Resources\RuanganResource;
use App\Models\Ruangan;
use Illuminate\Http\Response;

class RuanganController extends Controller
{
    public function index()
    {
        $ruangans = Ruangan::paginate(10);

        return RuanganResource::collection($ruangans);
    }

    public function store(StoreRuanganRequest $request)
    {
        $ruangan = Ruangan::create($request->validated());

        return new RuanganResource($ruangan);
    }

    public function show(Ruangan $ruangan)
    {
        return new RuanganResource($ruangan);
    }

    public function update(UpdateRuanganRequest $request, Ruangan $ruangan)
    {
        $ruangan->update($request->validated());

        return new RuanganResource($ruangan);
    }

    public function destroy(Ruangan $ruangan)
    {
        $ruangan->delete();

        return response()->json(['message' => 'Ruangan berhasil dihapus'], Response::HTTP_OK);
    }
}
