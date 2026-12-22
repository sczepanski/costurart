<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Produto;
use App\Models\Tecido;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ProdutoController extends Controller
{
    private const ICONES = [
        'Sofa', 'Bed', 'ShowerHead', 'Briefcase', 'Baby', 'Trees',
        'Sparkles', 'Shield', 'Sun', 'Moon', 'Layers', 'Crown',
        'MoveHorizontal', 'Ruler', 'Wrench', 'Clock', 'Check',
    ];

    public function index(): Response
    {
        return Inertia::render('Admin/Produtos/Index', [
            'produtos' => Produto::with('categoria')
                ->withCount('imagens')
                ->orderBy('ordem')
                ->orderBy('nome')
                ->paginate(15),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Produtos/Form', [
            'produto' => null,
            'opcoes' => $this->opcoesFormulario(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $produto = new Produto;
        $produto->fill($this->dadosValidados($request));
        $produto->save();

        $this->sincronizarRelacoes($produto, $request);

        return redirect()->route('admin.produtos.edit', $produto)->with('sucesso', 'Produto criado.');
    }

    public function edit(Produto $produto): Response
    {
        $produto->load(['categoria', 'imagens', 'tecidos', 'destaques', 'ambientes', 'detalhes']);

        return Inertia::render('Admin/Produtos/Form', [
            'produto' => [
                'id' => $produto->id,
                'nome' => $produto->nome,
                'slug' => $produto->slug,
                'titulo' => $produto->titulo,
                'descricao' => $produto->descricao,
                'texto_adicional' => $produto->texto_adicional,
                'ordem' => $produto->ordem,
                'ativo' => $produto->ativo,
                'categoria_id' => $produto->categoria_id,
                'tecidos' => $produto->tecidos->pluck('id')->all(),
                'imagens' => $produto->imagens->map(fn ($i) => [
                    'caminho' => $i->caminho,
                    'alt' => $i->alt,
                    'ordem' => $i->ordem,
                ])->all(),
                'destaques' => $produto->destaques->map(fn ($d) => [
                    'rotulo' => $d->rotulo,
                    'icone' => $d->icone,
                    'ordem' => $d->ordem,
                ])->all(),
                'ambientes' => $produto->ambientes->map(fn ($a) => [
                    'rotulo' => $a->rotulo,
                    'icone' => $a->icone,
                    'ordem' => $a->ordem,
                ])->all(),
                'detalhes' => $produto->detalhes->map(fn ($d) => [
                    'texto' => $d->texto,
                    'ordem' => $d->ordem,
                ])->all(),
            ],
            'opcoes' => $this->opcoesFormulario(),
        ]);
    }

    public function update(Request $request, Produto $produto): RedirectResponse
    {
        $produto->fill($this->dadosValidados($request, $produto));
        $produto->save();

        $this->sincronizarRelacoes($produto, $request);

        return back()->with('sucesso', 'Produto atualizado.');
    }

    public function destroy(Produto $produto): RedirectResponse
    {
        $produto->delete();

        return redirect()->route('admin.produtos.index')->with('sucesso', 'Produto excluído.');
    }

    private function dadosValidados(Request $request, ?Produto $produto = null): array
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable', 'string', 'max:255',
                Rule::unique('produtos', 'slug')
                    ->where('categoria_id', $request->integer('categoria_id'))
                    ->ignore($produto?->id),
            ],
            'titulo' => ['nullable', 'string', 'max:255'],
            'descricao' => ['nullable', 'string'],
            'texto_adicional' => ['nullable', 'string'],
            'ordem' => ['nullable', 'integer', 'min:0'],
            'ativo' => ['boolean'],
            'categoria_id' => ['required', 'exists:categorias,id'],
            'tecidos' => ['array'],
            'tecidos.*' => ['exists:tecidos,id'],
            'imagens' => ['array'],
            'imagens.*.caminho' => ['required', 'string', 'max:500'],
            'imagens.*.alt' => ['nullable', 'string', 'max:255'],
            'imagens.*.ordem' => ['nullable', 'integer', 'min:0'],
            'destaques' => ['array'],
            'destaques.*.rotulo' => ['required', 'string', 'max:255'],
            'destaques.*.icone' => ['nullable', 'string', 'max:100'],
            'destaques.*.ordem' => ['nullable', 'integer', 'min:0'],
            'ambientes' => ['array'],
            'ambientes.*.rotulo' => ['required', 'string', 'max:255'],
            'ambientes.*.icone' => ['nullable', 'string', 'max:100'],
            'ambientes.*.ordem' => ['nullable', 'integer', 'min:0'],
            'detalhes' => ['array'],
            'detalhes.*.texto' => ['required', 'string', 'max:500'],
            'detalhes.*.ordem' => ['nullable', 'integer', 'min:0'],
        ]);

        $dados['slug'] = $dados['slug'] ?: Str::slug($dados['nome']);
        $dados['ativo'] = $request->boolean('ativo');
        $dados['ordem'] = $dados['ordem'] ?? 0;

        return $dados;
    }

    private function sincronizarRelacoes(Produto $produto, Request $request): void
    {
        $produto->tecidos()->sync($request->input('tecidos', []));

        foreach (['imagens', 'destaques', 'ambientes', 'detalhes'] as $relacao) {
            $produto->{$relacao}()->delete();

            foreach ($request->input($relacao, []) as $i => $item) {
                $atributos = array_filter($item, fn ($v) => $v !== null && $v !== '');
                $atributos['ordem'] = $atributos['ordem'] ?? $i;
                $produto->{$relacao}()->create($atributos);
            }
        }
    }

    private function opcoesFormulario(): array
    {
        return [
            'categorias' => Categoria::where('ativo', true)->orderBy('ordem')->get(['id', 'nome']),
            'tecidos' => Tecido::where('ativo', true)->orderBy('ordem')->get(['id', 'nome']),
            'icones' => self::ICONES,
        ];
    }
}
