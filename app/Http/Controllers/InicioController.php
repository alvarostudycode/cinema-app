<?php

namespace App\Http\Controllers;

use App\Models\Filme;
use Illuminate\View\View;

class InicioController extends Controller
{
    public function index(): View
    {
        $filmesDestaque = Filme::with('realizador')
            ->latest()
            ->take(3)
            ->get();

        return view('inicio', compact('filmesDestaque'));
    }
}
