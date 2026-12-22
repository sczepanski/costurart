<?php

namespace App\Http\Controllers;

use App\Services\Catalogo;
use Inertia\Inertia;
use Inertia\Response;

class CatalogoController extends Controller
{
    public function cortinas(): Response
    {
        return $this->renderDescricao('Cortinas', 'cortinas', 'Prega');
    }

    public function persianas(): Response
    {
        return $this->renderDescricao('Persianas', 'persianas', 'Horizontal');
    }

    private function renderDescricao(string $pagina, string $slug, string $modeloPadrao): Response
    {
        $dados = Catalogo::descricaoCategoria($slug);

        return Inertia::render($pagina, [
            'type' => $dados['type'],
            'models' => $dados['models'],
            'defaultModel' => $modeloPadrao,
        ]);
    }

    public function acessorios(): Response
    {
        return Inertia::render('Acessorios', [
            'acessorios' => Catalogo::acessorios(),
        ]);
    }

    public function todos(): Response
    {
        $cortinas = Catalogo::descricaoCategoria('cortinas');
        $persianas = Catalogo::descricaoCategoria('persianas');

        return Inertia::render('Produtos/Index', [
            'cortinas' => [
                'type' => $cortinas['type'],
                'models' => $cortinas['models'],
                'defaultModel' => 'Prega',
            ],
            'persianas' => [
                'type' => $persianas['type'],
                'models' => $persianas['models'],
                'defaultModel' => 'Horizontal',
            ],
            'acessorios' => Catalogo::acessorios(),
        ]);
    }
}
