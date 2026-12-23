<?php

namespace Database\Factories;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Produto>
 */
class ProdutoFactory extends Factory
{
    protected $model = Produto::class;

    public function definition(): array
    {
        $nome = fake()->unique()->words(2, true);

        return [
            'categoria_id' => Categoria::factory(),
            'nome' => $nome,
            'slug' => Str::slug($nome).'-'.fake()->unique()->numberBetween(1000, 9999),
            'codigo' => fake()->optional()->bothify('??-####'),
            'titulo' => fake()->sentence(3),
            'descricao' => fake()->paragraph(),
            'texto_adicional' => fake()->optional()->paragraph(),
            'ordem' => fake()->numberBetween(1, 20),
            'ativo' => true,
        ];
    }
}
