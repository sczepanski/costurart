<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusOrcamento;
use App\Http\Controllers\Controller;
use App\Models\Ambiente;
use App\Models\Categoria;
use App\Models\Cor;
use App\Models\MensagemContato;
use App\Models\Orcamento;
use App\Models\Produto;
use App\Models\Tecido;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $orcamentosPorStatus = Orcamento::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return Inertia::render('Admin/Index', [
            'resumo' => [
                'produtos' => Produto::count(),
                'produtosAtivos' => Produto::where('ativo', true)->count(),
                'produtosInativos' => Produto::where('ativo', false)->count(),
                'orcamentos' => Orcamento::count(),
                'orcamentosNovos' => (int) ($orcamentosPorStatus[StatusOrcamento::Novo->value] ?? 0),
                'orcamentosEmContato' => (int) ($orcamentosPorStatus[StatusOrcamento::EmContato->value] ?? 0),
                'orcamentosFechados' => (int) ($orcamentosPorStatus[StatusOrcamento::Fechado->value] ?? 0),
                'orcamentosPerdidos' => (int) ($orcamentosPorStatus[StatusOrcamento::Perdido->value] ?? 0),
                'mensagens' => MensagemContato::count(),
                'mensagensSemana' => MensagemContato::where('created_at', '>=', now()->subDays(7))->count(),
                'mensagensNaoLidas' => MensagemContato::whereNull('lida_em')->count(),
                'categorias' => Categoria::count(),
                'tecidos' => Tecido::count(),
                'cores' => Cor::count(),
                'ambientes' => Ambiente::count(),
            ],
            'ultimosOrcamentos' => Orcamento::query()
                ->latest()
                ->limit(5)
                ->get(['id', 'nome', 'status', 'created_at']),
            'ultimasMensagens' => MensagemContato::query()
                ->latest()
                ->limit(5)
                ->get(['id', 'nome', 'lida_em', 'created_at']),
            'statusOpcoes' => collect(StatusOrcamento::cases())
                ->mapWithKeys(fn ($s) => [$s->value => $s->label()]),
        ]);
    }
}
