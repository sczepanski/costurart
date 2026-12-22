<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CadastroController;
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

    Route::prefix('cadastros/{tipo}')
        ->whereIn('tipo', ['categorias', 'tecidos', 'cores', 'ambientes'])
        ->name('cadastros.')
        ->group(function () {
            Route::get('/', [CadastroController::class, 'index'])->name('index');
            Route::get('/novo', [CadastroController::class, 'create'])->name('create');
            Route::post('/', [CadastroController::class, 'store'])->name('store');
            Route::get('/{item}/editar', [CadastroController::class, 'edit'])->name('edit');
            Route::put('/{item}', [CadastroController::class, 'update'])->name('update');
            Route::delete('/{item}', [CadastroController::class, 'destroy'])->name('destroy');
        });
});
