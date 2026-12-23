<?php

namespace Database\Seeders;

use App\Models\Ambiente;
use App\Models\Categoria;
use App\Models\Cor;
use App\Models\Produto;
use App\Models\Tecido;
use Illuminate\Database\Seeder;

class CatalogoSeeder extends Seeder
{
    public function run(): void
    {
        $this->criarCategorias();
        $this->criarTecidos();
        $this->criarAmbientesECores();
        $this->vincularTecidoCores();
        $this->criarProdutos();
    }

    private function criarCategorias(): void
    {
        $categorias = [
            [
                'nome' => 'Cortinas',
                'slug' => 'cortinas',
                'descricao' => "Trazem elegância e aconchego, controlando a\nluz e valorizando seu ambiente.",
                'ordem' => 1,
            ],
            [
                'nome' => 'Persianas',
                'slug' => 'persianas',
                'descricao' => "Controle preciso de luz e privacidade, com design moderno e\nfuncional para qualquer ambiente.",
                'ordem' => 2,
            ],
            [
                'nome' => 'Acessórios',
                'slug' => 'acessorios',
                'ordem' => 3,
            ],
        ];

        foreach ($categorias as $dados) {
            Categoria::updateOrCreate(['slug' => $dados['slug']], $dados);
        }
    }

    private function criarTecidos(): void
    {
        $tecidos = [
            'Linho',
            'Voil',
            'Veludo',
            'Alumínio',
            'PVC',
            'Tecido',
            'Tecido Blackout',
            'Tecido Solar',
            'Screen',
            'Bambu',
        ];

        foreach ($tecidos as $ordem => $nome) {
            Tecido::updateOrCreate(['nome' => $nome], ['ordem' => $ordem + 1]);
        }
    }

    private function criarAmbientesECores(): void
    {
        $ambientes = [
            'Sala de estar',
            'Quarto',
            'Cozinha',
            'Banheiro',
            'Escritório / Home office',
            'Varanda / Área externa',
            'Quarto do bebê',
            'Outro',
        ];

        foreach ($ambientes as $ordem => $nome) {
            Ambiente::updateOrCreate(['nome' => $nome], ['ordem' => $ordem + 1]);
        }

        $cores = [
            'Branco',
            'Bege',
            'Cinza',
            'Azul',
            'Verde',
            'Rosa',
            'Amarelo',
            'Cru',
            'Estampado',
            'Outro',
        ];

        foreach ($cores as $ordem => $nome) {
            Cor::updateOrCreate(['nome' => $nome], ['ordem' => $ordem + 1]);
        }
    }

    private function vincularTecidoCores(): void
    {
        // Relação real aproximada: cada tecido oferece apenas as cores em que costuma ser encontrado
        $mapa = [
            'Linho' => ['Branco', 'Bege', 'Cru', 'Cinza', 'Azul', 'Verde', 'Estampado'],
            'Voil' => ['Branco', 'Bege', 'Cru', 'Rosa', 'Amarelo'],
            'Veludo' => ['Branco', 'Bege', 'Cinza', 'Azul', 'Verde'],
            'Alumínio' => ['Branco', 'Bege', 'Cinza', 'Azul', 'Verde'],
            'PVC' => ['Branco', 'Bege', 'Cinza', 'Azul', 'Verde', 'Amarelo'],
            'Tecido' => ['Branco', 'Bege', 'Cinza', 'Azul', 'Verde'],
            'Tecido Blackout' => ['Branco', 'Cinza', 'Azul', 'Verde', 'Bege'],
            'Tecido Solar' => ['Branco', 'Bege', 'Cinza', 'Verde', 'Azul'],
            'Screen' => ['Branco', 'Bege', 'Cinza', 'Verde'],
            'Bambu' => ['Cru', 'Bege', 'Branco', 'Cinza'],
        ];

        Tecido::all()->each(function (Tecido $tecido) use ($mapa) {
            $nomes = $mapa[$tecido->nome] ?? [];
            $tecido->cores()->sync(Cor::whereIn('nome', $nomes)->pluck('id'));
        });
    }

    private function criarProdutos(): void
    {
        $produtos = [
            // Cortinas
            [
                'categoria' => 'cortinas',
                'nome' => 'Prega',
                'slug' => 'prega',
                'titulo' => 'Prega Macho',
                'descricao' => 'Caimento impecável e sofisticado, com volume e movimento natural no tecido.',
                'texto_adicional' => 'Combina com diversos tecidos e estilos. Um clássico que nunca sai de moda.',
                'ordem' => 1,
                'imagens' => ['/images/modelos/prega-linho.jpg', '/images/modelos/prega-linho-veludo.jpg', '/images/modelos/prega-voil.png'],
                'tecidos' => ['Linho', 'Voil', 'Veludo'],
                'destaques' => [
                    ['rotulo' => 'Volume e caimento marcado', 'icone' => 'Sparkles'],
                    ['rotulo' => 'Pode ser dupla (linho + voil)', 'icone' => 'Layers'],
                    ['rotulo' => 'Estilo clássico', 'icone' => 'Crown'],
                ],
                'ambientes' => [
                    ['rotulo' => 'Sala de Estar', 'icone' => 'Sofa'],
                    ['rotulo' => 'Quarto', 'icone' => 'Bed'],
                    ['rotulo' => 'Escritório', 'icone' => 'Briefcase'],
                ],
            ],
            [
                'categoria' => 'cortinas',
                'nome' => 'Ilhós',
                'slug' => 'ilhos',
                'titulo' => 'Ilhós',
                'descricao' => 'Moderna e prática, com argolas metálicas que deslizam com facilidade.',
                'texto_adicional' => 'Ótima para controlar a luz e dar um toque industrial ao ambiente.',
                'ordem' => 2,
                'imagens' => ['/images/modelos/ilhos.png'],
                'tecidos' => ['Linho', 'Voil'],
                'destaques' => [
                    ['rotulo' => 'Desliza com facilidade', 'icone' => 'MoveHorizontal'],
                    ['rotulo' => 'Bom controle de luz', 'icone' => 'Sun'],
                    ['rotulo' => 'Visual contemporâneo', 'icone' => 'Sparkles'],
                ],
                'ambientes' => [
                    ['rotulo' => 'Sala de Estar', 'icone' => 'Sofa'],
                    ['rotulo' => 'Quarto', 'icone' => 'Bed'],
                    ['rotulo' => 'Home Office', 'icone' => 'Monitor'],
                ],
            ],
            [
                'categoria' => 'cortinas',
                'nome' => 'Franzido',
                'slug' => 'franzido',
                'titulo' => 'Franzido',
                'descricao' => 'Ondas suaves e naturais que trazem leveza, textura e um toque romântico.',
                'texto_adicional' => 'Filtra a luz com delicadeza e deixa o ambiente acolhedor.',
                'ordem' => 3,
                'imagens' => ['/images/modelos/prega-voil.png'],
                'tecidos' => ['Voil', 'Linho'],
                'destaques' => [
                    ['rotulo' => 'Leve e delicada', 'icone' => 'Feather'],
                    ['rotulo' => 'Luz suave e difusa', 'icone' => 'Sun'],
                    ['rotulo' => 'Ondas naturais', 'icone' => 'Waves'],
                ],
                'ambientes' => [
                    ['rotulo' => 'Quarto', 'icone' => 'Bed'],
                    ['rotulo' => 'Sala de Estar', 'icone' => 'Sofa'],
                ],
            ],
            [
                'categoria' => 'cortinas',
                'nome' => 'Wave',
                'slug' => 'wave',
                'titulo' => 'Wave',
                'descricao' => 'Ondas uniformes criadas por trilho especial, para um visual contemporâneo.',
                'texto_adicional' => 'Acabamento clean e minimalista, ideal para ambientes modernos.',
                'ordem' => 4,
                'imagens' => ['/images/modelos/prega-linho.jpg'],
                'tecidos' => ['Linho', 'Voil'],
                'destaques' => [
                    ['rotulo' => 'Ondas uniformes', 'icone' => 'Waves'],
                    ['rotulo' => 'Visual minimalista', 'icone' => 'Sparkles'],
                    ['rotulo' => 'Trilho especial', 'icone' => 'MoveHorizontal'],
                ],
                'ambientes' => [
                    ['rotulo' => 'Sala de Estar', 'icone' => 'Sofa'],
                    ['rotulo' => 'Escritório', 'icone' => 'Briefcase'],
                    ['rotulo' => 'Cozinha', 'icone' => 'Utensils'],
                ],
            ],
            [
                'categoria' => 'cortinas',
                'nome' => 'Xale',
                'slug' => 'xale',
                'titulo' => 'Xale',
                'descricao' => 'Clássica e elegante, com acabamento que simula um xale sobreposto.',
                'texto_adicional' => 'Traz luxo e sofisticação a ambientes formais e de alto padrão.',
                'ordem' => 5,
                'imagens' => ['/images/modelos/prega-linho-veludo.jpg'],
                'tecidos' => ['Veludo', 'Linho'],
                'destaques' => [
                    ['rotulo' => 'Visual sofisticado', 'icone' => 'Crown'],
                    ['rotulo' => 'Efeito sobreposto', 'icone' => 'Layers'],
                    ['rotulo' => 'Ideal para ambientes formais', 'icone' => 'Sparkles'],
                ],
                'ambientes' => [
                    ['rotulo' => 'Sala de Estar', 'icone' => 'Sofa'],
                    ['rotulo' => 'Quarto', 'icone' => 'Bed'],
                    ['rotulo' => 'Escritório', 'icone' => 'Briefcase'],
                ],
            ],
            [
                'categoria' => 'cortinas',
                'nome' => 'Bandô',
                'slug' => 'bando',
                'titulo' => 'Bandô',
                'descricao' => 'Acabamento superior que esconde o trilho e valoriza a janela.',
                'texto_adicional' => 'Pode ser usado sozinho ou combinado com outras cortinas.',
                'ordem' => 6,
                'imagens' => ['/images/modelos/ilhos.png'],
                'tecidos' => ['Linho', 'Veludo'],
                'destaques' => [
                    ['rotulo' => 'Esconde o trilho', 'icone' => 'PanelTop'],
                    ['rotulo' => 'Combina com outras cortinas', 'icone' => 'Layers'],
                    ['rotulo' => 'Acabamento superior', 'icone' => 'Sparkles'],
                ],
                'ambientes' => [
                    ['rotulo' => 'Sala de Estar', 'icone' => 'Sofa'],
                    ['rotulo' => 'Cozinha', 'icone' => 'Utensils'],
                    ['rotulo' => 'Escritório', 'icone' => 'Briefcase'],
                ],
            ],

            // Persianas
            [
                'categoria' => 'persianas',
                'nome' => 'Horizontal',
                'slug' => 'horizontal',
                'titulo' => 'Persiana Horizontal',
                'descricao' => 'Clássica e versátil, com lâminas horizontais que permitem controle preciso da luz.',
                'texto_adicional' => 'Ideal para escritórios e residências, oferece excelente privacidade e controle solar.',
                'ordem' => 1,
                'imagens' => ['/images/modelos/persiana-horizontal.jpg'],
                'tecidos' => ['Alumínio', 'PVC'],
                'destaques' => [
                    ['rotulo' => 'Controle preciso de luz', 'icone' => 'Sun'],
                    ['rotulo' => 'Alta durabilidade', 'icone' => 'Shield'],
                    ['rotulo' => 'Fácil limpeza', 'icone' => 'Sparkles'],
                ],
                'ambientes' => [
                    ['rotulo' => 'Escritório', 'icone' => 'Monitor'],
                    ['rotulo' => 'Sala de Estar', 'icone' => 'Sofa'],
                    ['rotulo' => 'Cozinha', 'icone' => 'Utensils'],
                ],
            ],
            [
                'categoria' => 'persianas',
                'nome' => 'Vertical',
                'slug' => 'vertical',
                'titulo' => 'Persiana Vertical',
                'descricao' => 'Lâminas verticais que giram 180°, permitindo controle total da entrada de luz.',
                'texto_adicional' => 'Perfeita para janelas grandes e portas de vidro, traz elegância e funcionalidade.',
                'ordem' => 2,
                'imagens' => ['/images/modelos/persiana-vertical.jpg'],
                'tecidos' => ['Tecido', 'PVC'],
                'destaques' => [
                    ['rotulo' => 'Gira 180°', 'icone' => 'MoveHorizontal'],
                    ['rotulo' => 'Visual moderno', 'icone' => 'Waves'],
                    ['rotulo' => 'Bom controle de luz', 'icone' => 'Sun'],
                ],
                'ambientes' => [
                    ['rotulo' => 'Sala de Estar', 'icone' => 'Sofa'],
                    ['rotulo' => 'Escritório', 'icone' => 'Briefcase'],
                    ['rotulo' => 'Cozinha', 'icone' => 'Utensils'],
                ],
            ],
            [
                'categoria' => 'persianas',
                'nome' => 'Rolô',
                'slug' => 'rolo',
                'titulo' => 'Persiana Rolô',
                'descricao' => 'Prática e moderna, com sistema de enrolamento que ocupa pouco espaço.',
                'texto_adicional' => 'Disponível em diversos tecidos, desde os que bloqueiam 100% da luz até os filtrantes.',
                'ordem' => 3,
                'imagens' => ['/images/modelos/persiana-rolo.jpg'],
                'tecidos' => ['Tecido Blackout', 'Tecido Solar', 'Screen'],
                'destaques' => [
                    ['rotulo' => 'Blackout disponível', 'icone' => 'Eye'],
                    ['rotulo' => 'Design compacto', 'icone' => 'Sparkles'],
                    ['rotulo' => 'Controle térmico', 'icone' => 'Thermometer'],
                ],
                'ambientes' => [
                    ['rotulo' => 'Quarto', 'icone' => 'Bed'],
                    ['rotulo' => 'Home Office', 'icone' => 'Monitor'],
                    ['rotulo' => 'Sala de TV', 'icone' => 'Sofa'],
                ],
            ],
            [
                'categoria' => 'persianas',
                'nome' => 'Romana',
                'slug' => 'romana',
                'titulo' => 'Persiana Romana',
                'descricao' => 'Elegante com lâminas que se empilham ao serem levantadas, criando um visual sofisticado.',
                'texto_adicional' => 'Combina funcionalidade de persiana com a elegância de cortina, ideal para ambientes refinados.',
                'ordem' => 4,
                'imagens' => ['/images/modelos/persiana-romana.jpg'],
                'tecidos' => ['Tecido', 'Bambu'],
                'destaques' => [
                    ['rotulo' => 'Visual sofisticado', 'icone' => 'Crown'],
                    ['rotulo' => 'Lâminas empilháveis', 'icone' => 'Layers'],
                    ['rotulo' => 'Estilo único', 'icone' => 'Sparkles'],
                ],
                'ambientes' => [
                    ['rotulo' => 'Sala de Estar', 'icone' => 'Sofa'],
                    ['rotulo' => 'Quarto', 'icone' => 'Bed'],
                    ['rotulo' => 'Escritório', 'icone' => 'Briefcase'],
                ],
            ],
            [
                'categoria' => 'persianas',
                'nome' => 'Motorizada',
                'slug' => 'motorizada',
                'titulo' => 'Persiana Motorizada',
                'descricao' => 'Conforto máximo com controle remoto ou automação, ideal para janelas de difícil acesso.',
                'texto_adicional' => 'Pode ser integrada a sistemas de automação residencial, programando horários de abertura/fechamento.',
                'ordem' => 5,
                'imagens' => ['/images/modelos/persiana-motorizada.jpg'],
                'tecidos' => ['Alumínio', 'Tecido'],
                'destaques' => [
                    ['rotulo' => 'Controle remoto', 'icone' => 'Sparkles'],
                    ['rotulo' => 'Automação disponível', 'icone' => 'Crown'],
                    ['rotulo' => 'Conforto total', 'icone' => 'Shield'],
                ],
                'ambientes' => [
                    ['rotulo' => 'Sala de Estar', 'icone' => 'Sofa'],
                    ['rotulo' => 'Quarto', 'icone' => 'Bed'],
                    ['rotulo' => 'Home Office', 'icone' => 'Monitor'],
                ],
            ],

            // Acessórios
            ['categoria' => 'acessorios', 'nome' => 'Almofadas', 'slug' => 'almofadas', 'titulo' => 'Almofadas', 'ordem' => 1, 'imagens' => ['/images/accesorios/almofadas.webp']],
            ['categoria' => 'acessorios', 'nome' => 'Deslizantes', 'slug' => 'deslizantes', 'titulo' => 'Deslizantes', 'ordem' => 2, 'imagens' => ['/images/accesorios/deslizantes.webp']],
            ['categoria' => 'acessorios', 'nome' => 'Entretelas', 'slug' => 'entretelas', 'titulo' => 'Entretelas', 'ordem' => 3, 'imagens' => ['/images/accesorios/entretelas.webp']],
            ['categoria' => 'acessorios', 'nome' => 'Ilhós', 'slug' => 'ilhos', 'titulo' => 'Ilhós', 'ordem' => 4, 'imagens' => ['/images/accesorios/ilhos.webp']],
            ['categoria' => 'acessorios', 'nome' => 'Kit Wave', 'slug' => 'kit-wave', 'titulo' => 'Kit Wave', 'ordem' => 5, 'imagens' => ['/images/accesorios/kitwave.webp']],
            ['categoria' => 'acessorios', 'nome' => 'Pingentes', 'slug' => 'pingentes', 'titulo' => 'Pingentes', 'ordem' => 6, 'imagens' => ['/images/accesorios/pingentes.webp']],
            ['categoria' => 'acessorios', 'nome' => 'Tecidos', 'slug' => 'tecidos', 'titulo' => 'Tecidos', 'ordem' => 7, 'imagens' => ['/images/accesorios/tecidos.webp']],
            ['categoria' => 'acessorios', 'nome' => 'Trilho Suíço', 'slug' => 'trilho-suico', 'titulo' => 'Trilho Suíço', 'ordem' => 8, 'imagens' => ['/images/accesorios/trilhosuico.webp']],
            ['categoria' => 'acessorios', 'nome' => 'Varões', 'slug' => 'varoes', 'titulo' => 'Varões', 'ordem' => 9, 'imagens' => ['/images/accesorios/varoes.webp']],
        ];

        foreach ($produtos as $dados) {
            $this->criarProduto($dados);
        }
    }

    private function criarProduto(array $dados): void
    {
        $categoria = Categoria::where('slug', $dados['categoria'])->firstOrFail();

        $produto = Produto::updateOrCreate(
            ['categoria_id' => $categoria->id, 'slug' => $dados['slug']],
            [
                'nome' => $dados['nome'],
                'titulo' => $dados['titulo'],
                'descricao' => $dados['descricao'] ?? null,
                'texto_adicional' => $dados['texto_adicional'] ?? null,
                'ordem' => $dados['ordem'],
            ]
        );

        $produto->imagens()->delete();
        foreach ($dados['imagens'] ?? [] as $ordem => $caminho) {
            $produto->imagens()->create([
                'caminho' => $caminho,
                'alt' => $dados['titulo'],
                'ordem' => $ordem + 1,
            ]);
        }

        $produto->destaques()->delete();
        foreach ($dados['destaques'] ?? [] as $ordem => $destaque) {
            $produto->destaques()->create($destaque + ['ordem' => $ordem + 1]);
        }

        $produto->ambientes()->delete();
        foreach ($dados['ambientes'] ?? [] as $ordem => $ambiente) {
            $produto->ambientes()->create($ambiente + ['ordem' => $ordem + 1]);
        }

        $produto->detalhes()->delete();
        foreach ($dados['detalhes'] ?? [] as $ordem => $texto) {
            $produto->detalhes()->create(['texto' => $texto, 'ordem' => $ordem + 1]);
        }

        if (isset($dados['tecidos'])) {
            $ids = Tecido::whereIn('nome', $dados['tecidos'])->pluck('id');
            $produto->tecidos()->sync($ids);
        }
    }
}
