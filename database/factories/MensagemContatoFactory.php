<?php

namespace Database\Factories;

use App\Models\MensagemContato;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MensagemContato>
 */
class MensagemContatoFactory extends Factory
{
    protected $model = MensagemContato::class;

    public function definition(): array
    {
        return [
            'nome' => fake()->name(),
            'whatsapp' => fake()->numerify('(##) 9####-####'),
            'email' => fake()->optional()->safeEmail(),
            'mensagem' => fake()->paragraph(),
            'lida_em' => null,
        ];
    }
}
