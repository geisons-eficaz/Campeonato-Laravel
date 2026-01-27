<?php

namespace App\Services;

class CampeonatoService
{
    public static function listar()
    {
        return [
            [
                'id' => 1,
                'nome' => 'Campeonato Brasileiro',
                'status' => 'Em andamento',
                'descricao' => 'Principal campeonato de clubes do futebol brasileiro.',
            ],
            [
                'id' => 2,
                'nome' => 'Copa do Brasil',
                'status' => 'Finalizado',
                'descricao' => 'Competição nacional em formato eliminatório.',
            ],
            [
                'id' => 3,
                'nome' => 'Libertadores',
                'status' => 'Em breve',
                'descricao' => 'Maior torneio de clubes da América do Sul.',
            ],
        ];
    }

    public static function buscarPorId($id)
    {
        foreach (self::listar() as $campeonato) {
            if ($campeonato['id'] == $id) {
                return $campeonato;
            }
        }

        return null;
    }
}
