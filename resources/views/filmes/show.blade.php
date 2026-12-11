@extends('layouts.app')

@section('titulo', $filme->titulo)

@section('conteudo')
    <p style="margin-bottom: 1.5rem;">
        <a href="{{ route('filmes.index') }}" class="botao">← Voltar à Lista de Filmes</a>
    </p>

    <article class="cartao" style="padding: 2rem;">
        <h1 style="margin-top: 0;">{{ $filme->titulo }}</h1>
        <p><strong>Género:</strong> {{ $filme->genero }}</p>
        <p><strong>Duração:</strong> {{ $filme->duracao_minutos }} minutos</p>
        <p><strong>Data de Estreia:</strong> {{ $filme->data_estreia->format('d/m/Y') }}</p>
        <p><strong>Realizador (Autor):</strong>
            <a href="{{ route('realizadores.show', $filme->realizador->id) }}" style="font-weight: bold; font-size: 1.1rem;">
                {{ $filme->realizador->nome }}
            </a>
        </p>

        @if($filme->sinopse)
            <hr style="margin: 1.5rem 0; border: 0; border-top: 1px solid var(--borda);">
            <p style="margin-bottom: 0;"><strong>Sinopse:</strong> {{ $filme->sinopse }}</p>
        @endif
    </article>
@endsection