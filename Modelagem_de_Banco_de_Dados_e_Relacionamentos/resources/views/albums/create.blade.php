@extends('layouts.app')

@section('title', 'Cadastrar Álbum')

@section('content')
    <h1>💿 Cadastrar Álbum</h1>

    @if ($artistas->isEmpty())
        <div class="error">
            ⚠️ Não há artistas cadastrados. Você precisa
            <a href="{{ route('artistas.create') }}">cadastrar um artista</a> antes de criar um álbum.
        </div>
    @else
        <form method="POST" action="{{ route('albums.store') }}">
            @csrf

            <label for="titulo">Título *</label>
            <input type="text" id="titulo" name="titulo" value="{{ old('titulo') }}" required>

            <label for="ano_lancamento">Ano de Lançamento</label>
            <input type="number" id="ano_lancamento" name="ano_lancamento"
                   min="1900" max="2100" value="{{ old('ano_lancamento') }}">

            <label for="capa_url">URL da Capa</label>
            <input type="url" id="capa_url" name="capa_url" value="{{ old('capa_url') }}">

            {{-- 🔑 Select carregando todos os artistas para vincular ao álbum --}}
            <label for="artista_id">Artista *</label>
            <select id="artista_id" name="artista_id" required>
                <option value="">— Selecione um artista —</option>
                @foreach ($artistas as $artista)
                    <option value="{{ $artista->id }}"
                        {{ old('artista_id') == $artista->id ? 'selected' : '' }}>
                        {{ $artista->nome }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Salvar Álbum</button>
        </form>
    @endif
@endsection
