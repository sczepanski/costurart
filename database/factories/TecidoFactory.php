<?php

namespace Database\Factories;

use App\Models\Tecido;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tecido>
 */
class TecidoFactory extends Factory
{
    protected $model = Tecido::class;

    public function definition(): array
    {
        return [
            'nome' => fake()->unique()->words(2, true),
            'ordem' => fake()->numberBetween(1, 20),
            'ativo' => true,
        ];
    }
}
