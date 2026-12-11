<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\FilmeController;
use App\Http\Controllers\RealizadorController;

Route::get('/', [InicioController::class, 'index'])->name('inicio');

Route::get('/filmes', [FilmeController::class, 'index'])->name('filmes.index');

Route::get('/filmes/{filme}', [FilmeController::class, 'show'])
    ->whereNumber('filme')
    ->name('filmes.show');

Route::get('/realizadores', [RealizadorController::class, 'index'])
    ->name('realizadores.index');

Route::get('/realizadores/{realizador}', [RealizadorController::class, 'show'])
    ->whereNumber('realizador')
    ->name('realizadores.show');

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});