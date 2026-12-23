<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusOrcamento;
use App\Http\Controllers\Controller;
use App\Models\Orcamento;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class OrcamentoController extends Controller
{
    public function index(Request $request): Response
    {
        $status = $request->input('status');
        $q = trim((string) $request->input('q', ''));

        $orcamentos = Orcamento::query()
            ->withCount('itens')
            ->when($status && StatusOrcamento::tryFrom($status), fn ($query) => $query->where('status', $status))
            ->when($q !== '', fn ($query) => $query->where(
                fn ($sub) => $sub->where('nome', 'like', "%{$q}%")
                    ->orWhere('whatsapp', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
            ))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Admin/Orcamentos/Index', [
            'orcamentos' => $orcamentos,
            'status' => $status,
            'q' => $q,
            'statusOpcoes' => collect(StatusOrcamento::cases())
                ->mapWithKeys(fn ($s) => [$s->value => $s->label()]),
        ]);
    }

    public function exportar()
    {
        $orcamentos = Orcamento::with('itens')->latest()->get();

        $resposta = response()->streamDownload(function () use ($orcamentos) {
            $saida = fopen('php://output', 'w');
            // BOM para o Excel reconhecer UTF-8
            fwrite($saida, "\xEF\xBB\xBF");

            fputcsv($saida, [
                'ID', 'Nome', 'WhatsApp', 'E-mail', 'Status', 'Recebido em',
                'Itens', 'Instalação', 'Prazo', 'Endereço', 'Observações',
            ], ';');

            foreach ($orcamentos as $orcamento) {
                $itens = $orcamento->itens->map(function ($item) {
                    $partes = array_filter([
                        $item->tipo,
                        ($item->altura && $item->largura) ? "{$item->altura}x{$item->largura}cm" : null,
                        $item->ambiente,
                        $item->modelo,
                        $item->tecido,
                        $item->cor,
                        $item->quantidade ? "{$item->quantidade}un" : null,
                    ]);

                    return implode(' — ', $partes);
                })->implode(' | ');

                fputcsv($saida, [
                    $orcamento->id,
                    $orcamento->nome,
                    $orcamento->whatsapp,
                    $orcamento->email,
                    $orcamento->status->label(),
                    $orcamento->created_at?->format('d/m/Y H:i'),
                    $itens,
                    $orcamento->instalacao,
                    $orcamento->prazo,
                    $orcamento->endereco,
                    $orcamento->observacoes,
                ], ';');
            }

            fclose($saida);
        }, 'orcamentos-'.now()->format('Y-m-d').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);

        return $resposta;
    }

    public function show(Orcamento $orcamento): Response
    {
        $orcamento->load('itens');

        return Inertia::render('Admin/Orcamentos/Show', [
            'orcamento' => $orcamento,
            'statusOpcoes' => collect(StatusOrcamento::cases())
                ->mapWithKeys(fn ($s) => [$s->value => $s->label()]),
        ]);
    }

    public function update(Request $request, Orcamento $orcamento): RedirectResponse
    {
        $dados = $request->validate([
            'status' => ['required', Rule::enum(StatusOrcamento::class)],
        ]);

        $orcamento->update($dados);

        return back()->with('sucesso', 'Status do orçamento atualizado.');
    }

    public function destroy(Orcamento $orcamento): RedirectResponse
    {
        $orcamento->delete();

        return redirect('/admin/orcamentos')->with('sucesso', 'Orçamento excluído.');
    }
}
