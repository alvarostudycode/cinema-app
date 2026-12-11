<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('filmes')]
#[Fillable(['realizador_id', 'titulo', 'genero', 'data_estreia', 'duracao_minutos', 'sinopse'])]
class Filme extends Model
{
    protected function casts(): array
    {
        return [
            'data_estreia' => 'date',
        ];
    }

    public function realizador(): BelongsTo
    {
        return $this->belongsTo(Realizador::class);
    }
}