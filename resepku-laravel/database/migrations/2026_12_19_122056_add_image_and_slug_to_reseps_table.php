<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reseps', function (Blueprint $table) {
            $table->string('image')->nullable();
            $table->string('slug')->nullable();
        });

        $usedSlugs = [];

        foreach (DB::table('reseps')->orderBy('id')->get(['id', 'judul']) as $resep) {
            $baseSlug = Str::slug($resep->judul) ?: 'resep-'.$resep->id;
            $slug = $baseSlug;
            $suffix = 2;

            while (isset($usedSlugs[$slug])) {
                $slug = $baseSlug.'-'.$suffix;
                $suffix++;
            }

            $usedSlugs[$slug] = true;

            DB::table('reseps')->where('id', $resep->id)->update(['slug' => $slug]);
        }

        Schema::table('reseps', function (Blueprint $table) {
            $table->unique('slug');
        });
    }

    public function down(): void
    {
        Schema::table('reseps', function (Blueprint $table) {
            $table->dropUnique('reseps_slug_unique');
            $table->dropColumn(['image', 'slug']);
        });
    }
};
