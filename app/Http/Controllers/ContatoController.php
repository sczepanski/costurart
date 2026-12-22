<?php

namespace App\Http\Controllers;

use App\Services\Catalogo;
use Inertia\Inertia;
use Inertia\Response;

class ContatoController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Contato', [
            'opcoes' => Catalogo::opcoesFormulario(),
        ]);
    }
}
