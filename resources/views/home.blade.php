@extends('layouts.app')

@section('content')
    <h1>Bem-vindo 👋</h1>

    <p>
        Este é um projeto de gerenciamento de campeonatos,
        desenvolvido com Laravel.
    </p>

    <a href="{{ route('campeonatos.index') }}">
        <button class="btn-home" style="margin-top: 20px;">Ver Campeonatos</button>
    </a>
@endsection
