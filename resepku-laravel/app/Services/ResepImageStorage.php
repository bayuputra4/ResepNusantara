<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

final class ResepImageStorage
{
    public function store(UploadedFile $image): string
    {
        $path = $image->store('resep', 'public');

        if (! is_string($path) || $path === '') {
            throw new RuntimeException('Gambar resep gagal disimpan.');
        }

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path === null || $path === '') {
            return;
        }

        $disk = Storage::disk('public');

        if ($disk->exists($path) && ! $disk->delete($path)) {
            Log::warning('Gambar resep gagal dihapus dari storage.', ['path' => $path]);
        }
    }
}
