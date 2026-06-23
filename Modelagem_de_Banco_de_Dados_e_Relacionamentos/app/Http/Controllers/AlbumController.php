<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Artista;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AlbumController extends Controller
{
    /**
     * Lista todos os álbuns com o nome do artista (eager loading).
     */
    public function index(): View
    {
        $albums = Album::with('artista')->latest()->get();
        return view('albums.index', compact('albums'));
    }

    /**
     * Formulário de criação de álbum.
     *
     * Carrega TODOS os artistas para popular o <select> da view,
     * permitindo vincular o álbum ao seu respectivo artista.
     */
    public function create(): View
    {
        $artistas = Artista::orderBy('nome')->get();
        return view('albums.create', compact('artistas'));
    }

    /**
     * Persiste o álbum garantindo que o artista_id existe na tabela artistas.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'titulo'         => ['required', 'string', 'max:255'],
            'ano_lancamento' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'capa_url'       => ['nullable', 'url', 'max:500'],
            'artista_id'     => ['required', 'exists:artistas,id'],
        ]);

        Album::create($validated);

        return redirect()
            ->route('albums.index')
            ->with('success', 'Álbum cadastrado e vinculado ao artista!');
    }
}
