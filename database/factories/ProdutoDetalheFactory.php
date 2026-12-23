<?php

namespace Database\Factories;

use App\Models\Produto;
use App\Models\ProdutoDetalhe;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProdutoDetalhe>
 */
class ProdutoDetalheFactory extends Factory
{
    protected $model = ProdutoDetalhe::class;

    public function definition(): array
    {
        return [
            'produto_id' => Produto::factory(),
            'texto' => fake()->sentence(),
            'ordem' => fake()->numberBetween(1, 10),
        ];
    }
}
