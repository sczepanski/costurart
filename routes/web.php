<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ProdutoController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\ContatoController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/produtos', [CatalogoController::class, 'todos'])->name('produtos');

Route::get('/contato', [ContatoController::class, 'index'])->name('contato');

Route::get('/admin/login', [AuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'store'])->name('admin.login.store');
Route::post('/admin/logout', [AuthController::class, 'destroy'])->name('admin.logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => Inertia::render('Admin/Index'))->name('dashboard');
    Route::resource('produtos', ProdutoController::class)->except('show');
});
