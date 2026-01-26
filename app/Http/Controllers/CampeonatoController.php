<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CampeonatoController extends Controller
{
    public function index()
    {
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
    }
}
