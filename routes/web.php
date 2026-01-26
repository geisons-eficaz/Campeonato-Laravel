<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function(){
    return view('home');
})->name('home');

Route::get('/campeonatos', function(){
    return view('campeonatos');
})->name('campeonatos');

Route::get('/sobre', function(){
    return view('sobre');
})->name('sobre');

Route::get('/campeonatos', function () {

    $campeonatos = [
        1 => [
            'nome' => 'Campeonato Brasileiro',
            'status' => 'Em andamento',
            'descricao' => 'Campeonato nacional com 20 times.'
        ],
        2 => [
            'nome' => 'Copa do Brasil',
            'status' => 'Finalizado',
            'descricao' => 'Torneio mata-mata nacional.'
        ],
        3 => [
            'nome' => 'Libertadores',
            'status' => 'Em breve',
            'descricao' => 'Principal torneio da América do Sul.'
        ],
    ];

    return view('campeonatos', compact('campeonatos'));
})->name('campeonatos');


Route::get('/campeonatos', function () {

    $campeonatos = [
        1 => [
            'nome' => 'Campeonato Brasileiro',
            'status' => 'Em andamento',
            'descricao' => 'Campeonato nacional com 20 times.'
        ],
        2 => [
            'nome' => 'Copa do Brasil',
            'status' => 'Finalizado',
            'descricao' => 'Torneio mata-mata nacional.'
        ],
        3 => [
            'nome' => 'Libertadores',
            'status' => 'Em breve',
            'descricao' => 'Principal torneio da América do Sul.'
        ],
    ];

    return view('campeonatos', compact('campeonatos'));
})->name('campeonatos');

Route::get('/campeonatos/{id}', function ($id) {

    $campeonatos = [
        1 => [
            'nome' => 'Campeonato Brasileiro',
            'status' => 'Em andamento',
            'descricao' => 'Campeonato nacional com 20 times.'
        ],
        2 => [
            'nome' => 'Copa do Brasil',
            'status' => 'Finalizado',
            'descricao' => 'Torneio mata-mata nacional.'
        ],
        3 => [
            'nome' => 'Libertadores',
            'status' => 'Em breve',
            'descricao' => 'Principal torneio da América do Sul.'
        ],
    ];

    abort_if(!isset($campeonatos[$id]), 404);

    $campeonato = $campeonatos[$id];

    return view('campeonatos-detalhe', compact('campeonato'));
})->name('campeonatos.detalhe');
