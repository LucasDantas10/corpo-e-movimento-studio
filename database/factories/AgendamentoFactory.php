<?php

namespace Database\Factories;

use App\Models\Agendamento;
use App\Models\Aluno;
use App\Models\Instrutor;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Agendamento> */
class AgendamentoFactory extends Factory
{
    public function definition(): array
    {
        $inicio = fake()->randomElement(['08:00', '09:00', '10:00', '14:00', '15:00']);
        $fim = (new \DateTime($inicio))->modify('+60 minutes')->format('H:i');
        $data = now()->next('Monday')->addDays(fake()->numberBetween(0, 4));

        return [
            'aluno_id' => Aluno::factory(),
            'instrutor_id' => Instrutor::factory(),
            'data' => $data->format('Y-m-d'),
            'horario_inicio' => $inicio,
            'horario_fim' => $fim,
            'valor_total' => fake()->randomFloat(2, 40, 200),
            'status' => 'pendente',
            'observacoes' => fake()->optional()->sentence(),
        ];
    }
}

