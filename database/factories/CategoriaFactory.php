<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Categoria>
 */
class CategoriaFactory extends Factory
{
    protected $model = Categoria::class;

    public function definition(): array
    {
        $nome = fake()->unique()->words(2, true);

        return [
            'nome' => $nome,
            'slug' => Str::slug($nome),
            'descricao' => fake()->sentence(),
            'ordem' => fake()->numberBetween(1, 20),
            'ativo' => true,
        ];
    }
}
