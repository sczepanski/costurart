<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Home');
})->name('home');

Route::get('/produtos', function () {
    return Inertia::render('Produtos/Index');
})->name('produtos');

Route::get('/cortinas', function () {
    return Inertia::render('Cortinas');
})->name('cortinas');

Route::get('/persianas', function () {
    return Inertia::render('Persianas');
})->name('persianas');

Route::get('/acessorios', function () {
    return Inertia::render('Acessorios');
})->name('acessorios');

Route::get('/contato', function () {
    return Inertia::render('Contato');
})->name('contato');
