<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Realizador;

class RealizadorSeeder extends Seeder
{
    public function run(): void
    {
        Realizador::create([
            'nome' => 'Christopher Nolan',
            'nacionalidade' => 'Britânica',
            'biografia' => 'Conhecido pelas suas estruturas narrativas complexas e blockbusters filosóficos.'
        ]);

        Realizador::create([
            'nome' => 'Steven Spielberg',
            'nacionalidade' => 'Americana',
            'biografia' => 'Pioneiro do cinema moderno e criador de alguns dos maiores sucessos de bilheteira da história.'
        ]);

        Realizador::create([
            'nome' => 'James Cameron',
            'nacionalidade' => 'Canadiana',
            'biografia' => 'Especialista em grandes produções épicas e avanços tecnológicos no cinema.'
        ]);

        Realizador::create([
            'nome' => 'Denis Villeneuve',
            'nacionalidade' => 'Canadiana',
            'biografia' => 'Reconhecido pela sua visão estética impressionante em ficção científica contemporânea.'
        ]);

        Realizador::create([
            'nome' => 'Peter Jackson',
            'nacionalidade' => 'Neozelandesa',
            'biografia' => 'Famoso por realizar a aclamada trilogia de O Senhor dos Anéis.'
        ]);
    }
}