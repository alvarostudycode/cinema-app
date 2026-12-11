@extends('layouts.app')

@section('titulo', 'Lista de Realizadores')

@section('conteudo')
    <h1 style="margin-top: 0;">Lista de Realizadores</h1>

    @if($realizadores->isEmpty())
        <x-alerta tipo="info">Nenhum realizador encontrado.</x-alerta>
    @else
        <div class="grelha">
            @foreach($realizadores as $realizador)
                <article class="cartao">
                    <h3 style="margin-top: 0;">{{ $realizador->nome }}</h3>
                    <p><strong>Nacionalidade:</strong> {{ $realizador->nacionalidade }}</p>
                    <p><strong>Filmes Registados:</strong> {{ $realizador->filmes_count }}</p>
                    <p style="margin-top: 1rem; margin-bottom: 0;">
                        <a href="{{ route('realizadores.show', $realizador->id) }}" class="botao">Ver Detalhes e Filmes</a>
                    </p>
                </article>
            @endforeach
        </div>
    @endif
@endsection