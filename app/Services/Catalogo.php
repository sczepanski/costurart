<?php

namespace App\Services;

use App\Models\Ambiente;
use App\Models\Categoria;
use App\Models\Cor;
use App\Models\Produto;
use App\Models\ProdutoImagem;
use App\Models\Tecido;
use Illuminate\Support\Facades\File;

class Catalogo
{
    /**
     * Dados das seções de categoria da home (ProductCategorySection).
     */
    public static function secoesHome(): array
    {
        return collect(['cortinas', 'persianas'])
            ->mapWithKeys(fn (string $slug) => [$slug => self::secaoCategoria($slug)])
            ->all();
    }

    private static function secaoCategoria(string $slug): array
    {
        $categoria = Categoria::where('slug', $slug)->where('ativo', true)->firstOrFail();
        $produtos = $categoria->produtos()->where('ativo', true)->get();

        $models = $produtos->map(function (Produto $produto) {
            $icone = "/assets/icons/{$produto->slug}.svg";

            return [
                'nome' => $produto->nome,
                'icone' => File::exists(public_path(ltrim($icone, '/'))) ? $icone : self::iconeCategoria($produto->categoria->slug),
            ];
        })->all();

        $images = $produtos
            ->flatMap(fn (Produto $produto) => self::imagensValidas($produto))
            ->take(3)
            ->map(fn (ProdutoImagem $imagem) => [
                'src' => $imagem->url,
                'alt' => $imagem->alt ?? $imagem->produto->titulo,
                'caption' => $imagem->produto->titulo,
            ])
            ->values()
            ->all();

        return ['models' => $models, 'images' => $images];
    }

    private static function iconeModelo(Produto $produto): ?string
    {
        $icone = "/assets/icons/{$produto->slug}.svg";

        return File::exists(public_path(ltrim($icone, '/'))) ? $icone : null;
    }

    private static function iconeCategoria(string $slug): string
    {
        return match ($slug) {
            'cortinas' => '/assets/icons/icon_cortinas.svg',
            'persianas' => '/assets/icons/icon_persianas.svg',
            default => '/assets/icons/icon_acessorios.svg',
        };
    }

    /**
     * Dados no formato esperado por ModelsDescription (aba de modelos).
     */
    public static function descricaoCategoria(string $slug): array
    {
        $categoria = Categoria::where('slug', $slug)->where('ativo', true)->firstOrFail();

        $models = $categoria->produtos()
            ->where('ativo', true)
            ->with(['imagens', 'tecidos', 'destaques', 'ambientes'])
            ->get()
            ->map(fn (Produto $produto) => [
                'name' => $produto->nome,
                'title' => $produto->titulo,
                'icone' => self::iconeModelo($produto),
                'fabric' => $produto->tecidos->first()?->nome,
                'fabrics' => $produto->tecidos->pluck('nome')->all(),
                'description' => $produto->descricao,
                'additional' => $produto->texto_adicional,
                'highlights' => $produto->destaques->map(fn ($d) => [
                    'icon' => $d->icone,
                    'label' => $d->rotulo,
                ])->all(),
                'images' => self::imagensValidas($produto)->map(fn (ProdutoImagem $i) => [
                    'src' => $i->url,
                    'alt' => $i->alt ?? $produto->titulo,
                ])->all(),
                'ambientes' => $produto->ambientes->map(fn ($a) => [
                    'icon' => $a->icone,
                    'label' => $a->rotulo,
                ])->all(),
            ])
            ->all();

        return [
            'type' => [
                'title' => $categoria->nome,
                'description' => $categoria->descricao,
            ],
            'models' => $models,
        ];
    }

    /**
     * Mostruário: todos os produtos ativos com fotos para a página /produtos.
     */
    public static function mostruario(): array
    {
        return Produto::where('ativo', true)
            ->whereHas('categoria', fn ($q) => $q->where('ativo', true))
            ->with(['categoria', 'imagens', 'tecidos', 'ambientes'])
            ->orderBy('ordem')
            ->get()
            ->map(function (Produto $produto) {
                $imagens = self::imagensValidas($produto);

                return [
                    'id' => $produto->id,
                    'nome' => $produto->nome,
                    'titulo' => $produto->titulo,
                    'categoria' => $produto->categoria->nome,
                    'categoriaSlug' => $produto->categoria->slug,
                    'imagem' => $imagens->first()?->url ?? '/images/placeholder.png',
                    'imagens' => $imagens->isNotEmpty()
                        ? $imagens->map(fn (ProdutoImagem $i) => [
                            'src' => $i->url,
                            'alt' => $i->alt ?? $produto->titulo,
                        ])->all()
                        : [['src' => '/images/placeholder.png', 'alt' => $produto->titulo]],
                    'descricao' => $produto->descricao,
                    'textoAdicional' => $produto->texto_adicional,
                    'tecidos' => $produto->tecidos->pluck('nome')->all(),
                    'ambientes' => $produto->ambientes->pluck('rotulo')->all(),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Itens da galeria da home (ModelsGallery).
     */
    public static function galeria(): array
    {
        return Produto::where('ativo', true)
            ->whereHas('categoria', fn ($q) => $q->where('ativo', true))
            ->with(['categoria', 'imagens'])
            ->orderBy('ordem')
            ->get()
            ->map(fn (Produto $produto) => [
                'id' => $produto->id,
                'name' => $produto->titulo,
                'category' => $produto->categoria->nome,
                'image' => self::imagensValidas($produto)->first()?->url ?? '/images/placeholder.png',
                'alt' => $produto->titulo,
            ])
            ->values()
            ->all();
    }

    /**
     * Acessórios no formato esperado por AcessoriosDescription.
     */
    public static function acessorios(): array
    {
        return Produto::where('ativo', true)
            ->whereHas('categoria', fn ($q) => $q->where('slug', 'acessorios')->where('ativo', true))
            ->with('imagens')
            ->orderBy('ordem')
            ->get()
            ->map(fn (Produto $produto) => [
                'titulo' => $produto->nome,
                'imagem' => self::imagensValidas($produto)->first()?->url ?? '/images/placeholder.png',
            ])
            ->values()
            ->all();
    }

    /**
     * Opções do formulário de contato/orçamento (tecidos e modelos por tipo).
     */
    public static function opcoesFormulario(): array
    {
        return [
            'ambientes' => Ambiente::where('ativo', true)->orderBy('ordem')->pluck('nome')->all(),
            'tecidos' => Tecido::where('ativo', true)->orderBy('ordem')->pluck('nome')->all(),
            'cores' => Cor::where('ativo', true)->orderBy('ordem')->pluck('nome')->all(),
            'tecidoCores' => Tecido::where('ativo', true)
                ->orderBy('ordem')
                ->with('cores')
                ->get()
                ->mapWithKeys(fn (Tecido $tecido) => [
                    $tecido->nome => $tecido->cores->pluck('nome')->all(),
                ])
                ->all(),
            'modelos' => [
                'Cortina' => self::nomesProdutos('cortinas'),
                'Persiana' => self::nomesProdutos('persianas'),
            ],
            'modeloTecido' => [
                'Cortina' => self::tecidosPorModelo('cortinas'),
                'Persiana' => self::tecidosPorModelo('persianas'),
            ],
        ];
    }

    /**
     * Imagens do produto cujo arquivo existe de fato (descarta registros quebrados).
     */
    private static function imagensValidas(Produto $produto)
    {
        return $produto->imagens->filter->arquivoExiste()->values();
    }

    private static function tecidosPorModelo(string $slugCategoria): array
    {
        return Produto::where('ativo', true)
            ->whereHas('categoria', fn ($q) => $q->where('slug', $slugCategoria))
            ->orderBy('ordem')
            ->with('tecidos')
            ->get()
            ->mapWithKeys(fn (Produto $produto) => [
                $produto->nome => $produto->tecidos->pluck('nome')->all(),
            ])
            ->all();
    }

    private static function nomesProdutos(string $slugCategoria): array
    {
        return Produto::where('ativo', true)
            ->whereHas('categoria', fn ($q) => $q->where('slug', $slugCategoria))
            ->orderBy('ordem')
            ->pluck('nome')
            ->all();
    }
}
