<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaginaController;

// Conectando as URLs aos métodos do PaginaController
Route::get('/', [PaginaController::class, 'home'])->name('home');
Route::get('/sobre', [PaginaController::class, 'sobre'])->name('sobre');
Route::get('/contato', [PaginaController::class, 'contato'])->name('contato');