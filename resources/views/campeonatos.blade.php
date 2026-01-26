@extends('layouts.app')

@section('content')
<h1>Campeonatos</h1>

<div class="cards">
    @foreach ($campeonatos as $id => $campeonato)
    <div class="card">
        <h2>{{ $campeonato['nome'] }}</h2>
        <p>Status: {{ $campeonato['status'] }}</p>

        <a href="{{ route('campeonatos.detalhe', $id) }}">
            <button>Ver detalhes</button>
        </a>
    </div>
    @endforeach
</div>
@endsection