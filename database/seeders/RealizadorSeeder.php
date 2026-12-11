<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Realizador;

class RealizadorSeeder extends Seeder
{
    public function run(): void
    {
        $realizadores = [
            [
                'nome' => 'Christopher Nolan',
                'nacionalidade' => 'Britânica',
                'biografia' => 'Conhecido pelas suas estruturas narrativas complexas, jogos com o tempo e blockbusters filosóficos de grande escala. Destaca-se pela forte aposta em efeitos práticos e fotografia imersiva em obras como Memento, A Origem, Interstellar e Oppenheimer. Estreou-se na realização de longas-metragens em 1998 com Following.'
            ],
            [
                'nome' => 'Steven Spielberg',
                'nacionalidade' => 'Americana',
                'biografia' => 'Pioneiro do cinema moderno e criador de alguns dos maiores sucessos de bilheteira e crítica da história. Ao longo de várias décadas, marcou o cinema de aventura, ficção científica e drama histórico com títulos como Tubarão, Parque Jurássico e A Lista de Schindler. A sua primeira longa-metragem para cinema foi The Sugarland Express, em 1974.'
            ],
            [
                'nome' => 'James Cameron',
                'nacionalidade' => 'Canadiana',
                'biografia' => 'Especialista em grandes produções épicas e avanços tecnológicos na indústria cinematográfica, incluindo CGI, captura de movimento e 3D. É o responsável por marcos como O Exterminador Implacável, Aliens, Titanic e a franquia Avatar. A sua primeira longa-metragem realizada foi Piranha II: The Spawning, em 1982.'
            ],
            [
                'nome' => 'Denis Villeneuve',
                'nacionalidade' => 'Canadiana',
                'biografia' => 'Reconhecido pela sua visão estética impressionante, ritmo tenso e abordagem contemplativa na ficção científica e no suspense contemporâneos. Ganhou grande projeção internacional com filmes como Incendies, O Chefe da Família, Blade Runner 2049, A Chegada e Dune. Realizou a sua primeira longa-metragem em 1998, com August 32nd on Earth.'
            ],
            [
                'nome' => 'Peter Jackson',
                'nacionalidade' => 'Neozelandesa',
                'biografia' => 'Famoso por realizar a aclamada trilogia de O Senhor dos Anéis, um projeto monumental que redefiniu o cinema de fantasia e os efeitos visuais. Além da Terra Média, destacou-se também com a trilogia O Hobbit, King Kong e documentários de restauro histórico. Estreou-se em longas-metragens em 1987 com Bad Taste.'
            ],
        ];

        foreach ($realizadores as $dados) {
            Realizador::updateOrCreate(
                ['nome' => $dados['nome']],
                [
                    'nacionalidade' => $dados['nacionalidade'],
                    'biografia' => $dados['biografia'],
                ]
            );
        }
    }
}