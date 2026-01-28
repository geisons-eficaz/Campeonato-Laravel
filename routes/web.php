<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CampeonatoController;

/*
|--------------------------------------------------------------------------
| Rotas principais
|--------------------------------------------------------------------------
*/

// HOME
Route::get('/', function () {
    return view('home');
})->name('home');

// LISTA DE CAMPEONATOS (acessada internamente)
Route::get('/campeonatos', [CampeonatoController::class, 'index'])
    ->name('campeonatos.index');

// DETALHE
Route::get('/campeonatos/{id}', [CampeonatoController::class, 'detalhe'])
    ->name('campeonatos.detalhe');

// SOBRE
Route::get('/sobre', function () {
    return view('sobre');
})->name('sobre');
