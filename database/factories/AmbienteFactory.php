<?php

namespace Database\Factories;

use App\Models\Ambiente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ambiente>
 */
class AmbienteFactory extends Factory
{
    protected $model = Ambiente::class;

    public function definition(): array
    {
        return [
            'nome' => fake()->unique()->words(2, true),
            'ordem' => fake()->numberBetween(1, 20),
            'ativo' => true,
        ];
    }
}
