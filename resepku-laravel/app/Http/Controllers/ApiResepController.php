<?php

namespace App\Http\Controllers;

use App\Models\Resep;
use App\Services\ResepImageStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiResepController extends Controller
{
    public function __construct(private ResepImageStorage $images) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => Resep::query()->latest()->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'estimasi' => ['nullable', 'string', 'max:50'],
            'tingkat' => ['nullable', 'string', 'max:50'],
            'porsi' => ['nullable', 'string', 'max:100'],
            'bahan' => ['required', 'string'],
            'langkah' => ['required', 'string'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $validated['image'] = $this->images->store($request->file('image'));
        $resep = Resep::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Resep berhasil ditambahkan',
            'data' => $resep,
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $resep = Resep::find($id);

        if ($resep === null) {
            return response()->json(['message' => 'Resep tidak ditemukan'], 404);
        }

        return response()->json(['status' => 'success', 'data' => $resep], 200);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $resep = Resep::find($id);

        if ($resep === null) {
            return response()->json(['message' => 'Resep tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'estimasi' => ['sometimes', 'nullable', 'string', 'max:50'],
            'tingkat' => ['sometimes', 'nullable', 'string', 'max:50'],
            'porsi' => ['sometimes', 'nullable', 'string', 'max:100'],
            'bahan' => ['required', 'string'],
            'langkah' => ['required', 'string'],
            'image' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $oldImage = $resep->image;

        if ($request->hasFile('image')) {
            $validated['image'] = $this->images->store($request->file('image'));
        }

        $resep->update($validated);

        if ($request->hasFile('image')) {
            $this->images->delete($oldImage);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Resep berhasil diperbarui.',
            'data' => $resep->refresh(),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $resep = Resep::find($id);

        if ($resep === null) {
            return response()->json(['message' => 'Resep tidak ditemukan'], 404);
        }

        $image = $resep->image;
        $resep->delete();
        $this->images->delete($image);

        return response()->json(['status' => 'success', 'message' => 'Resep berhasil dihapus.']);
    }
}
