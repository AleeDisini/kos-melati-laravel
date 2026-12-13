<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TipeKamarResource;
use App\Models\TipeKamar;
use Illuminate\Http\Request;

class TipeKamarApiController extends Controller
{
    public function index()
    {
        return TipeKamarResource::collection(TipeKamar::query()->orderBy('id')->get());
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $tipeKamar = TipeKamar::create($data);

        return (new TipeKamarResource($tipeKamar))
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $id)
    {
        return new TipeKamarResource(TipeKamar::findOrFail($id));
    }

    public function update(Request $request, int $id)
    {
        $tipeKamar = TipeKamar::findOrFail($id);
        $tipeKamar->update($this->validatedData($request));

        return new TipeKamarResource($tipeKamar->refresh());
    }

    public function destroy(int $id)
    {
        $tipeKamar = TipeKamar::findOrFail($id);
        $tipeKamar->delete();

        return response()->noContent();
    }

    /** @return array{tipe: string, ukuran: string, harga: int, fasilitas: string, deskripsi: string} */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'tipe' => ['required', 'string', 'max:50'],
            'ukuran' => ['required', 'string', 'max:30'],
            'harga' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'fasilitas' => ['required', 'string', 'max:65535'],
            'deskripsi' => ['required', 'string', 'max:65535'],
        ]);
    }
}
