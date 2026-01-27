<?php

namespace App\Http\Controllers;

use App\Services\CampeonatoService;

class CampeonatoController extends Controller
{
    public function index()
    {
        $campeonatos = CampeonatoService::listar();

        return view('campeonatos.index', compact('campeonatos'));
    }

    public function detalhe($id)
    {
        $campeonato = CampeonatoService::buscarPorId($id);

        if (!$campeonato) {
            abort(404);
        }

        return view('campeonatos-detalhe', compact('campeonato'));
    }
}
   
