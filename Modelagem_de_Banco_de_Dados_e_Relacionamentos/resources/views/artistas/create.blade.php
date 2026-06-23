@extends('layouts.app')

@section('title', 'Cadastrar Artista')

@section('content')
    <h1>🎤 Cadastrar Artista</h1>

    <form method="POST" action="{{ route('artistas.store') }}">
        @csrf

        <label for="nome">Nome *</label>
        <input type="text" id="nome" name="nome" value="{{ old('nome') }}" required>

        <label for="pais">País</label>
        <input type="text" id="pais" name="pais" value="{{ old('pais') }}">

        <label for="biografia">Biografia</label>
        <textarea id="biografia" name="biografia" rows="4">{{ old('biografia') }}</textarea>

        <button type="submit">Salvar Artista</button>
    </form>
@endsection
