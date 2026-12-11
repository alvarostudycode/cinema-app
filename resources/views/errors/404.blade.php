@extends('layouts.app')

@section('titulo', 'Página não encontrada')

@section('conteudo')
    <div style="text-align: center; padding: 3rem 0;">
        <h1>404 · Página Não Encontrada</h1>
        <p>O filme ou realizador que procuras não existe no sistema.</p>
        <p style="margin-top: 1.5rem;">
            <a href="{{ route('filmes.index') }}" class="botao">Voltar à Lista de Filmes</a>
        </p>
    </div>
@endsection