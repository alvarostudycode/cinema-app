<?php

namespace App\Http\Controllers;

use App\Models\Realizador;
use Illuminate\View\View;

class RealizadorController extends Controller
{
    public function index(): View
    {
        $realizadores = Realizador::withCount('filmes')
            ->orderBy('nome')
            ->get();

        return view('realizadores.index', compact('realizadores'));
    }

    public function show(Realizador $realizador): View
    {
        $realizador->load('filmes');

        return view('realizadores.show', compact('realizador'));
    }
}
