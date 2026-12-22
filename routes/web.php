<?php

use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\ContatoController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/produtos', [CatalogoController::class, 'todos'])->name('produtos');

Route::get('/cortinas', [CatalogoController::class, 'cortinas'])->name('cortinas');

Route::get('/persianas', [CatalogoController::class, 'persianas'])->name('persianas');

Route::get('/acessorios', [CatalogoController::class, 'acessorios'])->name('acessorios');

Route::get('/contato', [ContatoController::class, 'index'])->name('contato');
