<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProdutoRequest;
use App\Models\Categoria;
use App\Models\Produto;
use App\Models\Tecido;
use App\Services\ImagemUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ProdutoController extends Controller
{
    public function __construct(private readonly ImagemUpload $imagens) {}

    private const ICONES = [
        'Sofa', 'Bed', 'ShowerHead', 'Briefcase', 'Baby', 'Trees',
        'Sparkles', 'Shield', 'Sun', 'Moon', 'Layers', 'Crown',
        'MoveHorizontal', 'Ruler', 'Wrench', 'Clock', 'Check',
        'Eye', 'Feather', 'Monitor', 'PanelTop', 'Thermometer',
        'Utensils', 'Waves',
    ];

    public function index(Request $request): Response
    {
        $q = trim((string) $request->input('q', ''));

        $produtos = Produto::with('categoria')
            ->withCount('imagens')
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('nome', 'like', "%{$q}%")
                    ->orWhere('slug', 'like', "%{$q}%")
                    ->orWhere('codigo', 'like', "%{$q}%");
            }))
            ->orderBy('ordem')
            ->orderBy('nome')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Admin/Produtos/Index', [
            'produtos' => $produtos,
            'q' => $q,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Produtos/Form', [
            'produto' => null,
            'ordemPadrao' => ((int) Produto::max('ordem')) + 1,
            'opcoes' => $this->opcoesFormulario(),
        ]);
    }

    public function store(ProdutoRequest $request): RedirectResponse
    {
        $produto = new Produto;
        $produto->fill($this->dadosValidados($request));
        $produto->save();

        $this->sincronizarRelacoes($produto, $request);

        return redirect()->route('admin.produtos.index')->with('sucesso', 'Produto criado.');
    }

    public function edit(Produto $produto): Response
    {
        $produto->load(['categoria', 'imagens', 'tecidos', 'destaques', 'ambientes', 'detalhes']);

        return Inertia::render('Admin/Produtos/Form', [
            'produto' => [
                'id' => $produto->id,
                'nome' => $produto->nome,
                'slug' => $produto->slug,
                'codigo' => $produto->codigo,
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

    public function update(ProdutoRequest $request, Produto $produto): RedirectResponse
    {
        $produto->fill($this->dadosValidados($request));
        $produto->save();

        $this->sincronizarRelacoes($produto, $request);

        return redirect()->route('admin.produtos.index')->with('sucesso', 'Produto atualizado.');
    }

    public function destroy(Produto $produto): RedirectResponse
    {
        $produto->delete();

        return redirect()->route('admin.produtos.index')->with('sucesso', 'Produto excluído.');
    }

    private function dadosValidados(ProdutoRequest $request): array
    {
        $dados = $request->validated();
        $dados['slug'] = $dados['slug'] ?: Str::slug($dados['nome']);
        $dados['ativo'] = $request->boolean('ativo');
        $dados['ordem'] = $dados['ordem'] ?? 0;

        return $dados;
    }

    private function sincronizarRelacoes(Produto $produto, ProdutoRequest $request): void
    {
        $produto->tecidos()->sync($request->input('tecidos', []));

        foreach (['imagens', 'destaques', 'ambientes', 'detalhes'] as $relacao) {
            $produto->{$relacao}()->delete();

            foreach ($request->input($relacao, []) as $i => $item) {
                unset($item['arquivo'], $item['preview']);

                if ($relacao === 'imagens' && ($arquivo = $request->file("imagens.{$i}.arquivo"))) {
                    $item['caminho'] = $this->imagens->storeWebp($arquivo, 'produtos');
                }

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
