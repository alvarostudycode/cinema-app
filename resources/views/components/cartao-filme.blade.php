@props(['filme'])

<article class="cartao cartao-filme">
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