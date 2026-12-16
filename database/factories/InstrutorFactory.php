<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class InstrutorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nome' => fake()->name(),
            'cpf' => fake()->unique()->numerify('###.###.###-##'),
            'telefone' => fake()->numerify('(##) 9####-####'),
            'especialidade' => fake()->randomElement(['Pilates', 'Personal Trainer', 'Treinamento Funcional']),
            'ativo' => true,
        ];
    }
}
