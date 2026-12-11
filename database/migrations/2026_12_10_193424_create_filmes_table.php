<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('filmes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('realizador_id')->constrained('realizadores')->cascadeOnDelete();
            $table->string('titulo', 150);
            $table->string('genero', 50);
            $table->date('data_estreia');
            $table->unsignedSmallInteger('duracao_minutos');
            $table->text('sinopse')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('filmes');
    }
};