<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: cria a tabela 'albums' (lado "N" do relacionamento 1:N).
 *
 * ✅ A Foreign Key 'artista_id' está aqui porque cada álbum pertence a EXATAMENTE
 * UM artista, enquanto um artista pode ter VÁRIOS álbuns. Por isso a FK fica
 * sempre no lado "muitos" (N) do relacionamento.
 *
 * onDelete('cascade'): ao remover o artista, seus álbuns também são removidos.
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::create('albums', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->year('ano_lancamento')->nullable();
            $table->string('capa_url')->nullable();

            // 🔑 Foreign Key — relacionamento 1:N (Artista 1 — N Álbuns)
            $table->foreignId('artista_id')
                  ->constrained('artistas')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('albums');
    }
};
