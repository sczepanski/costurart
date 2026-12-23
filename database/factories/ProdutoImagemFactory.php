<?php

namespace Database\Factories;

use App\Models\Produto;
use App\Models\ProdutoImagem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProdutoImagem>
 */
class ProdutoImagemFactory extends Factory
{
    protected $model = ProdutoImagem::class;

    public function definition(): array
    {
        return [
            'produto_id' => Produto::factory(),
            'caminho' => '/images/modelos/'.fake()->slug().'.jpg',
            'alt' => fake()->sentence(3),
            'ordem' => fake()->numberBetween(1, 10),
        ];
    }
}
