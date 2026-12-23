<?php

namespace Database\Factories;

use App\Models\Produto;
use App\Models\ProdutoDestaque;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProdutoDestaque>
 */
class ProdutoDestaqueFactory extends Factory
{
    protected $model = ProdutoDestaque::class;

    public function definition(): array
    {
        return [
            'produto_id' => Produto::factory(),
            'rotulo' => fake()->sentence(3),
            'icone' => 'Sparkles',
            'ordem' => fake()->numberBetween(1, 10),
        ];
    }
}
