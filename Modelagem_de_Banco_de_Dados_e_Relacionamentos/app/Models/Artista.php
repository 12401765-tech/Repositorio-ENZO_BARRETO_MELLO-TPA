<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Artista extends Model
{
    use HasFactory;

    protected $table = 'artistas';

    protected $fillable = [
        'nome',
        'pais',
        'biografia',
    ];

    /**
     * Relacionamento 1:N — Um Artista possui MUITOS Álbuns.
     *
     * O método hasMany() é declarado no lado "1" do relacionamento.
     * Eloquent procura por padrão a coluna 'artista_id' na tabela 'albums'.
     */
    public function albums(): HasMany
    {
        return $this->hasMany(Album::class, 'artista_id');
    }
}
