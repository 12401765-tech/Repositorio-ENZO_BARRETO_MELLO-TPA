@extends('layouts.app')

@section('title', 'Artistas')

@section('content')
    <h1>🎤 Artistas</h1>
    <p><a href="{{ route('artistas.create') }}">➕ Novo Artista</a></p>

    @if ($artistas->isEmpty())
        <p>Nenhum artista cadastrado ainda.</p>
    @else
        <ul>
            @foreach ($artistas as $artista)
                <li>
                    <strong>{{ $artista->nome }}</strong>
                    @if ($artista->pais) — {{ $artista->pais }} @endif
                    <em>({{ $artista->albums_count }} álbum/ns)</em>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
