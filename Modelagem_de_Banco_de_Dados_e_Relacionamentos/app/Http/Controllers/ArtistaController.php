<?php

namespace App\Http\Controllers;

use App\Models\Artista;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ArtistaController extends Controller
{
    /**
     * Lista todos os artistas cadastrados.
     */
    public function index(): View
    {
        $artistas = Artista::withCount('albums')->orderBy('nome')->get();
        return view('artistas.index', compact('artistas'));
    }

    /**
     * Exibe o formulário de cadastro de um novo artista.
     */
    public function create(): View
    {
        return view('artistas.create');
    }

    /**
     * Processa o formulário e persiste o artista no banco.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nome'      => ['required', 'string', 'max:255'],
            'pais'      => ['nullable', 'string', 'max:100'],
            'biografia' => ['nullable', 'string'],
        ]);

        Artista::create($validated);

        return redirect()
            ->route('artistas.index')
            ->with('success', 'Artista cadastrado com sucesso!');
    }
}
