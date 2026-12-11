<?php

namespace App\Http\Controllers;

use App\Models\Filme;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FilmeController extends Controller
{
    public function index(Request $request): View
    {
        $genero = $request->query('genero');
        $pesquisa = $request->query('pesquisa');

        $filmes = Filme::with('realizador')
            ->when($genero, fn ($query) => $query->where('genero', $genero))
            ->when($pesquisa, fn ($query) => $query->where('titulo', 'like', "%{$pesquisa}%"))
            ->orderBy('titulo')
            ->get();

        $generos = Filme::select('genero')->distinct()->pluck('genero');

        return view('filmes.index', compact('filmes', 'generos', 'genero', 'pesquisa'));
    }

    public function show(Filme $filme): View
    {
        $filme->load('realizador');

        return view('filmes.show', compact('filme'));
    }
}