<?php

namespace App\Http\Controllers;

use App\Models\Resep;
use App\Services\ResepImageStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ResepController extends Controller
{
    public function __construct(private ResepImageStorage $images) {}

    public function index(): View
    {
        $reseps = Resep::query()->orderBy('id')->get();

        return view('resep.index', compact('reseps'));
    }

    public function create(): View
    {
        return view('resep.create');
    }

    public function store(Request $request): RedirectResponse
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
        Resep::create($validated);

        return redirect()->route('resep.index')->with('success', 'Resep berhasil ditambahkan.');
    }

    public function show(string $slug): View
    {
        $resep = Resep::query()->where('slug', $slug)->first();

        if ($resep === null && ctype_digit($slug)) {
            $resep = Resep::find($slug);
        }

        abort_if($resep === null, 404);

        return view('resep.show', compact('resep'));
    }

    public function edit(int $id): View
    {
        $resep = Resep::findOrFail($id);

        return view('resep.edit', compact('resep'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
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

        $resep = Resep::findOrFail($id);
        $oldImage = $resep->image;

        if ($request->hasFile('image')) {
            $validated['image'] = $this->images->store($request->file('image'));
        }

        $resep->update($validated);

        if ($request->hasFile('image')) {
            $this->images->delete($oldImage);
        }

        return redirect()->route('resep.index')->with('success', 'Resep berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $resep = Resep::findOrFail($id);
        $image = $resep->image;
        $resep->delete();
        $this->images->delete($image);

        return redirect()->route('resep.index')->with('success', 'Resep berhasil dihapus.');
    }
}
