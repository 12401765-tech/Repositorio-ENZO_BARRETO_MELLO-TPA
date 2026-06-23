<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: cria a tabela 'artistas' (lado "1" do relacionamento 1:N).
 *
 * Esta tabela NÃO recebe a Foreign Key, pois um artista pode ter vários álbuns —
 * colocar uma FK aqui exigiria múltiplas linhas por artista ou um array de IDs,
 * o que violaria a Primeira Forma Normal (1FN).
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::create('artistas', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('pais')->nullable();
            $table->text('biografia')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artistas');
    }
};
