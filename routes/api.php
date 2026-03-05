<?php

use App\Http\Controllers\PokemonController;
use App\Http\Controllers\BannedPokemonController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\SecretKeyMiddleware;

Route::prefix('info')->group(function () {
    Route::get('/', [PokemonController::class, 'index']);
    Route::get('/{name}', [PokemonController::class, 'show']);

    Route::middleware(SecretKeyMiddleware::class)->group(function () {
        Route::post('/', [PokemonController::class, 'add']);
        Route::delete('/{name}', [PokemonController::class, 'remove']);
    });
});

Route::prefix('banned')->middleware(SecretKeyMiddleware::class)->group(function () {
    Route::get('/', [BannedPokemonController::class, 'index']);
    Route::post('/', [BannedPokemonController::class, 'add']);
    Route::delete('/{id}', [BannedPokemonController::class, 'remove']);
});