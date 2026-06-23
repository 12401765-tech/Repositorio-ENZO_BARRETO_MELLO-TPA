@extends('layouts.app')

@section('title', 'Álbuns')

@section('content')
    <h1>💿 Álbuns</h1>
    <p><a href="{{ route('albums.create') }}">➕ Novo Álbum</a></p>

    @if ($albums->isEmpty())
        <p>Nenhum álbum cadastrado ainda.</p>
    @else
        <ul>
            @foreach ($albums as $album)
                <li>
                    <strong>{{ $album->titulo }}</strong>
                    @if ($album->ano_lancamento) ({{ $album->ano_lancamento }}) @endif
                    — 🎤 {{ $album->artista->nome ?? 'Artista removido' }}
                </li>
            @endforeach
        </ul>
    @endif
@endsection
