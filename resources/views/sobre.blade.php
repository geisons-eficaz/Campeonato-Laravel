@extends('layouts.app')

@section('content')
    <h1>ℹ️ Sobre o Projeto</h1>

    <p style="margin-top: 20px;">
        Este projeto foi desenvolvido com o objetivo de estudar e praticar
        o desenvolvimento de aplicações web utilizando <strong>Laravel</strong>.
    </p>

    <p style="margin-top: 10px;">
        A aplicação simula o gerenciamento de campeonatos esportivos,
        permitindo visualizar listas e detalhes de cada campeonato.
    </p>

    <p style="margin-top: 10px;">
        Tecnologias utilizadas:
    </p>

    <ul>
        <li>PHP 8+</li>
        <li>Laravel 10</li>
        <li>Blade Templates</li>
        <li>HTML & CSS</li>
    </ul>

    <a href="{{ route('home') }}">
        <button style="margin-top: 30px;">⬅ Voltar para Home</button>
    </a>
@endsection
