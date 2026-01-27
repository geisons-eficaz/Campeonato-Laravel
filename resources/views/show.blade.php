@extends('layouts.app')

@section('content')
    <h1>Detalhe do Campeonato</h1>
    <p>ID recebido: {{ $id }}</p>

    <a href="{{ route('campeonatos.index') }}">Voltar</a>
@endsection
