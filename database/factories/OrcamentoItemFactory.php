<?php

namespace Database\Factories;

use App\Models\Orcamento;
use App\Models\OrcamentoItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrcamentoItem>
 */
class OrcamentoItemFactory extends Factory
{
    protected $model = OrcamentoItem::class;

    public function definition(): array
    {
        return [
            'orcamento_id' => Orcamento::factory(),
            'tipo' => fake()->randomElement(['Cortina', 'Persiana', 'Outro']),
            'altura' => fake()->optional()->numberBetween(50, 300),
            'largura' => fake()->optional()->numberBetween(50, 300),
            'ambiente' => fake()->optional()->words(2, true),
            'modelo' => fake()->optional()->words(2, true),
            'tecido' => fake()->optional()->words(1, true),
            'cor' => fake()->optional()->colorName(),
            'quantidade' => fake()->numberBetween(1, 5),
        ];
    }
}
