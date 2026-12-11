@extends('layouts.app')

@section('titulo', $realizador->nome)

@section('conteudo')
    <p style="margin-bottom: 1.5rem;">
        <a href="{{ route('realizadores.index') }}" class="botao">← Voltar à Lista de Realizadores</a>
    </p>

    <div class="cartao" style="margin-bottom: 2rem; padding: 2rem;">
        <h1 style="margin-top: 0;">Realizador: {{ $realizador->nome }}</h1>
        <p style="{{ $realizador->biografia ? 'margin-bottom: 0.5rem;' : 'margin-bottom: 0;' }}">
            <strong>Nacionalidade:</strong> {{ rtrim($realizador->nacionalidade, '.') }}.
        </p>
        @if($realizador->biografia)
            <p style="margin-bottom: 0;"><strong>Biografia:</strong> {{ $realizador->biografia }}</p>
        @endif
    </div>

    <h2>Filmes Realizados por {{ $realizador->nome }}</h2>

    @if($realizador->filmes->isEmpty())
        <x-alerta tipo="info">Este realizador ainda não tem filmes registados.</x-alerta>
    @else
        <div class="grelha">
            @foreach($realizador->filmes as $filme)
                <x-cartao-filme :filme="$filme" />
            @endforeach
        </div>
    @endif
@endsection