<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHakAksesRequest;
use App\Http\Requests\UpdateHakAksesRequest;
use App\Http\Resources\HakAksesResource;
use App\Models\HakAkses;
use Illuminate\Http\Response;

class HakAksesController extends Controller
{
    public function index()
    {
        $hakAkses = HakAkses::paginate(10);

        return HakAksesResource::collection($hakAkses);
    }

    public function store(StoreHakAksesRequest $request)
    {
        $hakAkses = HakAkses::create($request->validated());

        return new HakAksesResource($hakAkses);
    }

    public function show(HakAkses $hakAkses)
    {
        return new HakAksesResource($hakAkses);
    }

    public function update(UpdateHakAksesRequest $request, HakAkses $hakAkses)
    {
        $hakAkses->update($request->validated());

        return new HakAksesResource($hakAkses);
    }

    public function destroy(HakAkses $hakAkses)
    {
        $hakAkses->delete();

        return response()->json(['message' => 'Hak akses berhasil dihapus'], Response::HTTP_OK);
    }
}
