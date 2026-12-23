<?php

namespace Database\Factories;

use App\Models\Cor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cor>
 */
class CorFactory extends Factory
{
    protected $model = Cor::class;

    public function definition(): array
    {
        return [
            'nome' => fake()->unique()->colorName(),
            'ordem' => fake()->numberBetween(1, 20),
            'ativo' => true,
        ];
    }
}
