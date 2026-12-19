<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\ApiResepController;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('jwt.auth')->group(function (): void {
    Route::apiResource('resep', ApiResepController::class)->parameters([
        'resep' => 'id',
    ])->names('api.resep');

    Route::apiResource('programs', ApiResepController::class)->parameters([
        'programs' => 'id',
    ])->names('api.programs');
});
