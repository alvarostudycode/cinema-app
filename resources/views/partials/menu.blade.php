<header>
    <div class="contentor">
        <nav>
            <strong>
                🎬 <a href="{{ route('inicio') }}">{{ config('app.name') }}</a>
            </strong>

            <div class="topo-botoes">
                <a href="{{ route('inicio') }}"
                   class="topo-link"
                   @if (request()->routeIs('inicio')) aria-current="page" @endif>
                    Início
                </a>

                <a href="{{ route('filmes.index') }}"
                   class="topo-link"
                   @if (request()->routeIs('filmes.*')) aria-current="page" @endif>
                    Lista de Filmes
                </a>

                <a href="{{ route('realizadores.index') }}"
                   class="topo-link"
                   @if (request()->routeIs('realizadores.*')) aria-current="page" @endif>
                    Lista de Realizadores
                </a>
            </div>
        </nav>
    </div>
</header>