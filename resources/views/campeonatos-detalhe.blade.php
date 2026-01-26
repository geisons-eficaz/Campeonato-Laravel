@extends('layouts.app')

@section('content')
    <h1>{{ $campeonato['nome'] }}</h1>

    <p><strong>Status:</strong> {{ $campeonato['status'] }}</p>

    <p style="margin-top: 20px;">
        {{ $campeonato['descricao'] }}
    </p>

    <a href="{{ route('campeonatos') }}">
        <button style="margin-top: 30px;">⬅ Voltar</button>
    </a>
@endsection
