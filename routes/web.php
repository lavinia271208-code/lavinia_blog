<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CategoriaController;

Route::get('/', [BlogController::class, 'index'])->name('blog.index');

Route::post('/postagem', [BlogController::class, 'storePostagem'])->name('postagem.store');

Route::post('/comentario', [BlogController::class, 'storeComentario'])->name('comentario.store');

Route::resource('categorias', CategoriaController::class);