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
