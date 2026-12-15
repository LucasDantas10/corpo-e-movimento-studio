<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CatalogoFactory extends Factory
{
    public function definition(): array
    {
        $tipo = fake()->randomElement(['produto', 'servico']);
        return [
            'nome' => fake()->words(2, true),
            'descricao' => fake()->sentence(),
            'tipo' => $tipo,
            'categoria' => $tipo === 'produto' ? 'Acessórios' : 'Treinamento',
            'preco' => fake()->randomFloat(2, 10, 250),
            'duracao' => $tipo === 'servico' ? fake()->randomElement([30, 40, 50, 60, 90]) : null,
            'estoque' => $tipo === 'produto' ? fake()->numberBetween(1, 100) : null,
            'ativo' => true,
        ];
    }
}
