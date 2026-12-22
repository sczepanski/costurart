<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CadastroRequest;
use App\Models\Ambiente;
use App\Models\Categoria;
use App\Models\Cor;
use App\Models\Tecido;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class CadastroController extends Controller
{
    private static function tipos(): array
    {
        return [
            'categorias' => [
                'model' => Categoria::class,
                'titulo' => 'Categorias',
                'singular' => 'categoria',
                'genero' => 'f',
                'with' => ['produtos'],
                'detalhe' => fn (Categoria $m) => $m->slug,
                'campos' => [
                    ['name' => 'nome', 'label' => 'Nome', 'type' => 'text', 'obrigatorio' => true],
                    ['name' => 'slug', 'label' => 'Slug', 'type' => 'slug', 'placeholder' => 'Gerado do nome se vazio'],
                    ['name' => 'descricao', 'label' => 'Descrição', 'type' => 'textarea'],
                    ['name' => 'ordem', 'label' => 'Ordem', 'type' => 'number'],
                    ['name' => 'ativo', 'label' => 'Ativo', 'type' => 'checkbox'],
                ],
            ],
            'tecidos' => [
                'model' => Tecido::class,
                'titulo' => 'Tecidos',
                'singular' => 'tecido',
                'genero' => 'm',
                'with' => ['cores', 'produtos'],
                'detalhe' => fn (Tecido $m) => $m->cores->pluck('nome')->join(', '),
                'campos' => [
                    ['name' => 'nome', 'label' => 'Nome', 'type' => 'text', 'obrigatorio' => true],
                    ['name' => 'cores', 'label' => 'Cores disponíveis', 'type' => 'chips', 'opcoes' => 'cores'],
                    ['name' => 'ordem', 'label' => 'Ordem', 'type' => 'number'],
                    ['name' => 'ativo', 'label' => 'Ativo', 'type' => 'checkbox'],
                ],
            ],
            'cores' => [
                'model' => Cor::class,
                'titulo' => 'Cores',
                'singular' => 'cor',
                'genero' => 'f',
                'with' => ['tecidos'],
                'detalhe' => fn (Cor $m) => $m->tecidos->pluck('nome')->join(', '),
                'campos' => [
                    ['name' => 'nome', 'label' => 'Nome', 'type' => 'text', 'obrigatorio' => true],
                    ['name' => 'ordem', 'label' => 'Ordem', 'type' => 'number'],
                    ['name' => 'ativo', 'label' => 'Ativo', 'type' => 'checkbox'],
                ],
            ],
            'ambientes' => [
                'model' => Ambiente::class,
                'titulo' => 'Ambientes',
                'singular' => 'ambiente',
                'genero' => 'm',
                'campos' => [
                    ['name' => 'nome', 'label' => 'Nome', 'type' => 'text', 'obrigatorio' => true],
                    ['name' => 'ordem', 'label' => 'Ordem', 'type' => 'number'],
                    ['name' => 'ativo', 'label' => 'Ativo', 'type' => 'checkbox'],
                ],
            ],
        ];
    }

    private function config(string $tipo): array
    {
        $tipos = self::tipos();
        abort_unless(isset($tipos[$tipo]), 404);

        return $tipos[$tipo];
    }

    private function modelo(string $tipo, int $id): Model
    {
        $config = $this->config($tipo);

        return $config['model']::findOrFail($id);
    }

    public function index(Request $request, string $tipo): Response
    {
        $config = $this->config($tipo);
        $classe = $config['model'];
        $q = trim((string) $request->input('q', ''));

        $query = $classe::query()->orderBy('ordem')->orderBy('nome');
        if (isset($config['with'])) {
            $query->with($config['with']);
        }
        $query->when($q !== '', fn ($w) => $w->where('nome', 'like', "%{$q}%"));

        $itens = $query->get()->map(fn (Model $m) => [
            'id' => $m->id,
            'nome' => $m->nome,
            'ordem' => $m->ordem,
            'ativo' => (bool) $m->ativo,
            'detalhe' => isset($config['detalhe']) ? $config['detalhe']($m) : null,
        ])->values();

        return Inertia::render('Admin/Cadastros/Index', [
            'tipo' => $tipo,
            'titulo' => $config['titulo'],
            'singular' => $config['singular'],
            'itens' => $itens,
            'q' => $q,
        ]);
    }

    public function create(string $tipo): Response
    {
        $config = $this->config($tipo);
        $classe = $config['model'];

        return Inertia::render('Admin/Cadastros/Form', [
            ...$this->propsForm($tipo, null),
            'ordemPadrao' => ((int) $classe::max('ordem')) + 1,
        ]);
    }

    public function store(CadastroRequest $request, string $tipo): RedirectResponse
    {
        $config = $this->config($tipo);
        $dados = $this->dadosValidados($request);

        $item = $config['model']::create($dados['atributos']);
        $this->sincronizar($item, $dados);

        return redirect()->route('admin.cadastros.index', $tipo)->with('sucesso', ucfirst($config['singular']).' criado(a).');
    }

    public function edit(string $tipo, int $item): Response
    {
        $modelo = $this->modelo($tipo, $item);
        $config = $this->config($tipo);
        if (isset($config['with'])) {
            $modelo->load($config['with']);
        }

        $temCores = collect($config['campos'])->contains(fn ($c) => $c['name'] === 'cores');
        $campos = collect($config['campos'])->pluck('name')->reject(fn ($n) => $n === 'cores')->all();

        $dados = [];
        foreach ($campos as $campo) {
            $dados[$campo] = $modelo->{$campo};
        }
        $dados['cores'] = $temCores ? $modelo->cores->pluck('id')->all() : [];

        return Inertia::render('Admin/Cadastros/Form', $this->propsForm($tipo, [
            'id' => $modelo->id,
            ...$dados,
        ]));
    }

    public function update(CadastroRequest $request, string $tipo, int $item): RedirectResponse
    {
        $modelo = $this->modelo($tipo, $item);
        $config = $this->config($tipo);
        $dados = $this->dadosValidados($request);

        $modelo->fill($dados['atributos'])->save();
        $this->sincronizar($modelo, $dados);

        return redirect()->route('admin.cadastros.index', $tipo)->with('sucesso', ucfirst($config['singular']).' atualizado(a).');
    }

    public function destroy(string $tipo, int $item): RedirectResponse
    {
        $this->modelo($tipo, $item)->delete();

        return back()->with('sucesso', ucfirst($this->config($tipo)['singular']).' excluído(a).');
    }

    private function propsForm(string $tipo, ?array $item): array
    {
        $config = $this->config($tipo);

        return [
            'tipo' => $tipo,
            'titulo' => $config['titulo'],
            'singular' => $config['singular'],
            'genero' => $config['genero'],
            'campos' => $config['campos'],
            'item' => $item,
            'opcoes' => $this->opcoes($config),
        ];
    }

    private function opcoes(array $config): array
    {
        $temChips = collect($config['campos'])->contains(fn ($c) => ($c['type'] ?? null) === 'chips');

        return $temChips ? ['cores' => Cor::where('ativo', true)->orderBy('ordem')->get(['id', 'nome'])] : [];
    }

    private function dadosValidados(CadastroRequest $request): array
    {
        $dados = $request->validated();

        $atributos = collect($dados)->except('cores')->all();
        $atributos['ativo'] = $request->boolean('ativo');
        $atributos['ordem'] = $atributos['ordem'] ?? 0;

        if (isset($atributos['slug'])) {
            $atributos['slug'] = $atributos['slug'] ?: Str::slug($atributos['nome']);
        }

        return ['atributos' => $atributos, 'cores' => $dados['cores'] ?? null];
    }

    private function sincronizar(Model $item, array $dados): void
    {
        if ($dados['cores'] !== null && method_exists($item, 'cores')) {
            $item->cores()->sync($dados['cores']);
        }
    }
}
