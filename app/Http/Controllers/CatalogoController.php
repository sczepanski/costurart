<?php

namespace App\Http\Controllers;

use App\Services\Catalogo;
use Inertia\Inertia;
use Inertia\Response;

class CatalogoController extends Controller
{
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
