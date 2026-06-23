<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Album extends Model
{
    use HasFactory;

    protected $table = 'albums';

    protected $fillable = [
        'titulo',
        'ano_lancamento',
        'capa_url',
        'artista_id',
    ];

    /**
     * Relacionamento 1:N — Um Álbum PERTENCE a um único Artista.
     *
     * O método belongsTo() é declarado no lado "N" (que possui a Foreign Key).
     */
    public function artista(): BelongsTo
    {
        return $this->belongsTo(Artista::class, 'artista_id');
    }
}
