<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\ArtistaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Rotas de Artistas — cadastro e listagem
Route::get('/artistas',         [ArtistaController::class, 'index'])->name('artistas.index');
Route::get('/artistas/create',  [ArtistaController::class, 'create'])->name('artistas.create');
Route::post('/artistas',        [ArtistaController::class, 'store'])->name('artistas.store');

// Rotas de Álbuns — cadastro com vínculo ao artista
Route::get('/albums',           [AlbumController::class, 'index'])->name('albums.index');
Route::get('/albums/create',    [AlbumController::class, 'create'])->name('albums.create');
Route::post('/albums',          [AlbumController::class, 'store'])->name('albums.store');
