<?php

namespace Database\Factories;

use App\Enums\StatusOrcamento;
use App\Models\Orcamento;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Orcamento>
 */
class OrcamentoFactory extends Factory
{
    protected $model = Orcamento::class;

    public function definition(): array
    {
        return [
            'nome' => fake()->name(),
            'whatsapp' => fake()->numerify('(##) 9####-####'),
            'email' => fake()->safeEmail(),
            'instalacao' => fake()->randomElement(['sim', 'nao', null]),
            'prazo' => fake()->optional()->randomElement(['urgente', 'normal', 'flexivel']),
            'endereco' => fake()->optional()->address(),
            'observacoes' => fake()->optional()->sentence(),
            'status' => StatusOrcamento::Novo,
        ];
    }
}
