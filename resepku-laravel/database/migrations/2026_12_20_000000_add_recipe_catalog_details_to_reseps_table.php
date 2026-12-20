<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reseps', function (Blueprint $table): void {
            $table->text('deskripsi')->nullable();
            $table->string('estimasi', 50)->nullable();
            $table->string('tingkat', 50)->nullable();
            $table->string('porsi', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('reseps', function (Blueprint $table): void {
            $table->dropColumn(['deskripsi', 'estimasi', 'tingkat', 'porsi']);
        });
    }
};
