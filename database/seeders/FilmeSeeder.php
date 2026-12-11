<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Realizador;
use App\Models\Filme;

class FilmeSeeder extends Seeder
{
    public function run(): void
    {
        $nolan = Realizador::where('nome', 'Christopher Nolan')->first()->id;
        $spielberg = Realizador::where('nome', 'Steven Spielberg')->first()->id;
        $cameron = Realizador::where('nome', 'James Cameron')->first()->id;
        $villeneuve = Realizador::where('nome', 'Denis Villeneuve')->first()->id;
        $jackson = Realizador::where('nome', 'Peter Jackson')->first()->id;

        $filmes = [
            
            [
                'realizador_id' => $nolan,
                'titulo' => 'Inception',
                'genero' => 'Ficção Científica',
                'data_estreia' => '2010-07-16',
                'duracao_minutos' => 148,
                'sinopse' => 'Um ladrão especialista em roubar segredos corporativos através de sonhos partilhados.'
            ],
            [
                'realizador_id' => $nolan,
                'titulo' => 'Interstellar',
                'genero' => 'Ficção Científica',
                'data_estreia' => '2014-11-07',
                'duracao_minutos' => 169,
                'sinopse' => 'Uma equipa de exploradores viaja através de um buraco de minhoca no espaço para salvar a humanidade.'
            ],

            
            [
                'realizador_id' => $spielberg,
                'titulo' => 'Jurassic Park',
                'genero' => 'Aventura',
                'data_estreia' => '1993-06-11',
                'duracao_minutos' => 127,
                'sinopse' => 'Um parque temático com dinossauros clonados sofre uma falha crítica nos sistemas de segurança.'
            ],
            [
                'realizador_id' => $spielberg,
                'titulo' => 'E.T. o Extraterrestre',
                'genero' => 'Ficção Científica',
                'data_estreia' => '1982-06-11',
                'duracao_minutos' => 115,
                'sinopse' => 'Um rapaz faz amizade com um extraterrestre amigável e ajuda-o a regressar ao seu planeta.'
            ],

            [
                'realizador_id' => $cameron,
                'titulo' => 'Titanic',
                'genero' => 'Romance',
                'data_estreia' => '1997-12-19',
                'duracao_minutos' => 194,
                'sinopse' => 'Uma jovem aristocrata apaixona-se por um artista pobre a bordo do fatídico navio RMS Titanic.'
            ],
            [
                'realizador_id' => $cameron,
                'titulo' => 'Avatar',
                'genero' => 'Ficção Científica',
                'data_estreia' => '2009-12-18',
                'duracao_minutos' => 162,
                'sinopse' => 'Um ex-fuzileiro enviado para a lua Pandora fica dividido entre seguir ordens e proteger o mundo nativo.'
            ],

            

            [
                'realizador_id' => $villeneuve,
                'titulo' => 'Dune',
                'genero' => 'Ficção Científica',
                'data_estreia' => '2021-10-22',
                'duracao_minutos' => 155,
                'sinopse' => 'Paul Atreides viaja para o planeta mais perigoso do universo para garantir o futuro da sua família.'
            ],
            [
                'realizador_id' => $villeneuve,
                'titulo' => 'Blade Runner 2049',
                'genero' => 'Ficção Científica',
                'data_estreia' => '2017-10-06',
                'duracao_minutos' => 164,
                'sinopse' => 'Um novo replicante descobre um segredo há muito enterrado que o leva a procurar Rick Deckard.'
            ],

            [
                'realizador_id' => $jackson,
                'titulo' => 'O Senhor dos Anéis: A Sociedade do Anel',
                'genero' => 'Aventura',
                'data_estreia' => '2001-12-19',
                'duracao_minutos' => 178,
                'sinopse' => 'Um jovem hobbit herda um anel mágico e embarca numa jornada para o destruir na Montanha da Perdição.'
            ],
            [
                'realizador_id' => $jackson,
                'titulo' => 'O Hobbit: Uma Jornada Inesperada',
                'genero' => 'Aventura',
                'data_estreia' => '2012-12-14',
                'duracao_minutos' => 169,
                'sinopse' => 'Bilbo Baggins é recrutado pelo mago Gandalf para ajudar treze anões a recuperar a sua montanha.'
            ]
        ];

        foreach ($filmes as $f) {
            Filme::create($f);
        }
    }
}
