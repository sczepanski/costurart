<?php

namespace Database\Factories;

use App\Models\Produto;
use App\Models\ProdutoAmbiente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProdutoAmbiente>
 */
class ProdutoAmbienteFactory extends Factory
{
    protected $model = ProdutoAmbiente::class;

    public function definition(): array
    {
        return [
            'produto_id' => Produto::factory(),
            'rotulo' => fake()->words(2, true),
            'icone' => 'Sofa',
            'ordem' => fake()->numberBetween(1, 10),
        ];
    }
}
