@extends('layouts.app')

@section('titulo', 'Lista de Filmes')

@section('conteudo')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; gap: 1rem; flex-wrap: wrap;">
        <h1 style="margin: 0;">Lista de Filmes @if($genero) - {{ $genero }} @endif</h1>
        <a href="{{ route('filmes.index') }}" class="botao">Ver Todos os Filmes</a>
    </div>

    <div style="margin-bottom: 1.75rem; background: var(--superficie); padding: 1rem 1.25rem; border-radius: 8px; border: 1px solid var(--borda); display: flex; flex-direction: column; gap: 0.85rem;">
        <form action="{{ route('filmes.index') }}" method="GET" style="display: flex; gap: 0.6rem; flex-wrap: wrap; align-items: center; margin: 0;">
            @if($genero)
                <input type="hidden" name="genero" value="{{ $genero }}">
            @endif

            <input
                type="text"
                name="pesquisa"
                placeholder="Pesquisar filme por título..."
                value="{{ $pesquisa }}"
                style="flex: 1; min-width: 220px; padding: 0.55rem 0.9rem; border: 1px solid var(--borda); border-radius: 6px; font-size: 0.95rem; color: var(--texto); background: var(--fundo);"
            >

            <button type="submit" class="botao">Pesquisar</button>

            @if($pesquisa)
                <a href="{{ route('filmes.index', $genero ? ['genero' => $genero] : []) }}" class="botao botao-secundario">Limpar</a>
            @endif
        </form>

        <div style="display: flex; align-items: center; gap: 0.4rem; flex-wrap: wrap; font-size: 0.95rem;">
            <strong>Filtrar por Género:</strong>
            <a href="{{ route('filmes.index', $pesquisa ? ['pesquisa' => $pesquisa] : []) }}" style="color: var(--primaria); text-decoration: none; font-weight: {{ !$genero ? '700' : '500' }};">Todos</a>
            @foreach($generos as $g)
                <span style="color: var(--borda);">|</span>
                <a href="{{ route('filmes.index', array_filter(['genero' => $g, 'pesquisa' => $pesquisa])) }}" style="color: var(--primaria); text-decoration: none; font-weight: {{ $genero === $g ? '700' : '500' }};">{{ $g }}</a>
            @endforeach
        </div>
    </div>

    @if($filmes->isEmpty())
        <x-alerta tipo="aviso">
            Nenhum filme encontrado @if($pesquisa) com o título "{{ $pesquisa }}" @endif.
        </x-alerta>
    @else
        <div class="grelha">
            @foreach($filmes as $filme)
                <x-cartao-filme :filme="$filme" />
            @endforeach
        </div>
    @endif
@endsection