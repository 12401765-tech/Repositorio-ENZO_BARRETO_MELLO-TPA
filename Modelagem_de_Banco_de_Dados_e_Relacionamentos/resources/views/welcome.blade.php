@extends('layouts.app')

@section('title', 'Início — Artistas & Álbuns')

@section('content')
    <h1>🎶 Gerenciador de Artistas & Álbuns</h1>
    <p>Bem-vindo! Use os atalhos abaixo para começar.</p>

    <ul>
        <li><a href="{{ route('artistas.create') }}">➕ Cadastrar novo Artista</a></li>
        <li><a href="{{ route('artistas.index') }}">📋 Listar Artistas</a></li>
        <li><a href="{{ route('albums.create') }}">➕ Cadastrar novo Álbum</a></li>
        <li><a href="{{ route('albums.index') }}">📋 Listar Álbuns</a></li>
    </ul>
@endsection
