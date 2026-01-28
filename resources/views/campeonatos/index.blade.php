@extends('layouts.app')

@section('content')
<h1 class="page-title">Campeonatos</h1>

<div class="cards">
    @foreach ($campeonatos as $campeonato)
        <div class="card">
            <h2>{{ $campeonato['nome'] }}</h2>

            <span class="status {{ strtolower(str_replace(' ', '-', $campeonato['status'])) }}">
                {{ $campeonato['status'] }}
            </span>

            <a href="{{ route('campeonatos.detalhe', $campeonato['id']) }}" class="btn">
                Ver detalhes
            </a>
        </div>
    @endforeach
</div>
@endsection
