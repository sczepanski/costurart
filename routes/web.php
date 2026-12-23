<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CadastroController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MensagemController;
use App\Http\Controllers\Admin\OrcamentoController;
use App\Http\Controllers\Admin\ProdutoController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\ContatoController;
use App\Http\Controllers\HomeController;
use App\Services\Catalogo;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/produtos', [CatalogoController::class, 'todos'])->name('produtos');

Route::get('/galeria', fn () => Inertia::render('Galeria', [
    'produtos' => Catalogo::mostruario(),
]))->name('galeria');

Route::get('/contato', [ContatoController::class, 'index'])->name('contato');

Route::get('/politica-de-privacidade', fn () => Inertia::render('PoliticaPrivacidade'))->name('privacidade');

Route::get('/robots.txt', function () {
    return response("User-agent: *\nDisallow:\n\nSitemap: ".url('/sitemap.xml')."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
})->name('robots');

Route::get('/sitemap.xml', function () {
    $urls = ['/', '/produtos', '/galeria', '/contato', '/politica-de-privacidade'];
    $xml = '<?xml version="1.0" encoding="UTF-8"?>'
        .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'
        .collect($urls)->map(fn ($url) => '<url><loc>'.e(url($url)).'</loc><changefreq>weekly</changefreq></url>')->implode('')
        .'</urlset>';

    return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
})->name('sitemap');
Route::post('/contato', [ContatoController::class, 'mensagem'])->name('contato.store')->middleware('throttle:5,1');
Route::post('/orcamento', [ContatoController::class, 'orcamento'])->name('orcamento.store')->middleware('throttle:5,1');

Route::get('/admin/login', [AuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'store'])->name('admin.login.store');
Route::post('/admin/logout', [AuthController::class, 'destroy'])->name('admin.logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('produtos', ProdutoController::class)->except('show');
    Route::get('orcamentos/exportar', [OrcamentoController::class, 'exportar'])->name('orcamentos.exportar');
    Route::resource('orcamentos', OrcamentoController::class)->only(['index', 'show', 'update', 'destroy']);
    Route::patch('mensagens/{mensagem}/lida', [MensagemController::class, 'marcarComoLida'])->name('mensagens.lida');
    Route::resource('mensagens', MensagemController::class)
        ->only(['index', 'destroy'])
        ->parameters(['mensagens' => 'mensagem']);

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

Route::fallback(function () {
    return Inertia::render('Errors/NotFound')
        ->toResponse(request())
        ->setStatusCode(404);
});
