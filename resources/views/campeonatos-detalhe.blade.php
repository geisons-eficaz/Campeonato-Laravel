@extends('layouts.app')

@section('content')
<div class="detail-card">
    <h1>{{ $campeonato['nome'] }}</h1>

    <span class="status {{ strtolower(str_replace(' ', '-', $campeonato['status'])) }}">
        {{ $campeonato['status'] }}
    </span>

    <p class="description">
        {{ $campeonato['descricao'] }}
    </p>

    <a href="{{ route('campeonatos.index') }}" class="btn back">
        ⬅ Voltar para lista
    </a>
</div>
@endsection
