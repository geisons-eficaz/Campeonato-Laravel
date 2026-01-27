<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CampeonatoController;

Route::get('/', function () {
    return redirect('/campeonatos');
});

Route::get('/campeonatos', [CampeonatoController::class, 'index'])
    ->name('campeonatos.index');

Route::get('/campeonatos/{id}', [CampeonatoController::class, 'detalhe'])
    ->name('campeonatos.detalhe');

Route::get('/', function () {
    return redirect()->route('campeonatos.index');
})->name('home');

Route::get('/sobre', function () {
    return view('sobre');
})->name('sobre');
