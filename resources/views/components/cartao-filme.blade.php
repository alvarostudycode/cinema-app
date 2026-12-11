@props(['filme', 'destaque' => false])

@php
    $sombraCartao = $destaque ? match (strtolower(trim($filme->titulo))) {
        'inception' => '0 0 10px rgba(14, 165, 233, 0.35)',
        'interstellar' => '0 0 10px rgba(139, 92, 246, 0.35)',
        'jurassic park' => '0 0 10px rgba(34, 197, 94, 0.35)',
        default => null,
    } : null;
@endphp

<article class="cartao cartao-filme" @if($sombraCartao) style="box-shadow: {{ $sombraCartao }};" @endif>
    <h3>
        <a href="{{ route('filmes.show', $filme->id) }}">
            {{ $filme->titulo }}
        </a>
    </h3>

    <p><strong>Género:</strong> {{ $filme->genero }}</p>

    <p><strong>Duração:</strong> {{ $filme->duracao_minutos }} minutos</p>

    <p>
        <strong>Realizador:</strong>
        <a href="{{ route('realizadores.show', $filme->realizador->id) }}">
            {{ $filme->realizador->nome }}
        </a>
    </p>

    <p class="cartao-acoes">
        <a href="{{ route('filmes.show', $filme->id) }}" class="botao botao-pequeno">
            Ver Detalhes
        </a>
    </p>
</article>