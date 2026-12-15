<?php

namespace Database\Factories;

use App\Models\Aluno;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Aluno> */
class AlunoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nome' => fake()->name(),
            'cpf' => $this->gerarCpf(),
            'telefone' => fake()->numerify('(##) 9####-####'),
            'objetivo' => fake()->sentence(4),
            'restricoes_medicas' => fake()->optional()->sentence(),
        ];
    }

    private function gerarCpf(): string
    {
        $numeros = array_map('intval', str_split(fake()->numerify('#########')));
        for ($peso = 10; $peso >= 2; $peso--) $soma = ($soma ?? 0) + $numeros[10 - $peso] * $peso;
        $digito1 = (($soma * 10) % 11) % 10;
        $numeros[] = $digito1;
        $soma = 0;
        for ($i = 0; $i < 10; $i++) $soma += $numeros[$i] * (11 - $i);
        $digito2 = (($soma * 10) % 11) % 10;
        $cpf = implode('', $numeros) . $digito2;
        return substr($cpf, 0, 3).'.'.substr($cpf, 3, 3).'.'.substr($cpf, 6, 3).'-'.substr($cpf, 9, 2);
    }
}
