<?php

namespace Database\Seeders;

use App\Models\Resep;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class RecipeCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $catalogPath = database_path('seeders/data/resep.json');
        $catalog = json_decode(File::get($catalogPath), true, flags: JSON_THROW_ON_ERROR);

        foreach ($catalog['resep'] as $item) {
            $imageName = basename($item['gambar']);
            $imagePath = 'resep/'.$imageName;
            $imageSource = public_path('images/'.$imageName);

            if (! File::isFile($imageSource)) {
                throw new \RuntimeException("Recipe image not found: {$imageSource}");
            }

            if (! Storage::disk('public')->put($imagePath, File::get($imageSource))) {
                throw new \RuntimeException("Recipe image could not be copied to storage: {$imagePath}");
            }

            Resep::query()->updateOrCreate(
                ['judul' => $item['judul']],
                [
                    'kategori' => $item['kategori'],
                    'deskripsi' => $item['deskripsi'] ?? null,
                    'estimasi' => $item['estimasi'] ?? null,
                    'tingkat' => $item['tingkat'] ?? null,
                    'porsi' => $item['porsi'] ?? null,
                    'bahan' => implode(PHP_EOL, $item['bahan']),
                    'langkah' => $item['langkah'],
                    'image' => $imagePath,
                ]
            );
        }
    }
}
