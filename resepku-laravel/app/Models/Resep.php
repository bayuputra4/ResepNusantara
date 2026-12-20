<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Resep extends Model
{
    protected $fillable = [
        'judul',
        'kategori',
        'deskripsi',
        'estimasi',
        'tingkat',
        'porsi',
        'bahan',
        'langkah',
        'image',
    ];

    protected $appends = ['image_url'];

    protected static function booted(): void
    {
        static::saving(function (self $resep): void {
            if (! $resep->isDirty('judul') && $resep->slug !== null) {
                return;
            }

            $baseSlug = Str::slug($resep->judul) ?: 'resep';
            $slug = $baseSlug;
            $suffix = 2;

            while (true) {
                $query = static::query()->where('slug', $slug);

                if ($resep->exists) {
                    $query->where($resep->getKeyName(), '!=', $resep->getKey());
                }

                if (! $query->exists()) {
                    break;
                }

                $slug = $baseSlug.'-'.$suffix;
                $suffix++;
            }

            $resep->slug = $slug;
        });
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? Storage::disk('public')->url($this->image) : null;
    }
}
