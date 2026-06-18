<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CategoriaController;

Route::get('/', [BlogController::class, 'index'])->name('blog.index');

Route::post('/postagem', [BlogController::class, 'salvarPostagem'])->name('postagem.salvar');

Route::post('/comentario', [BlogController::class, 'salvarComentario'])->name('comentario.salvar');

Route::resource('categorias', CategoriaController::class);