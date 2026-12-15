<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Closure;

class AlunoFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $digitos = preg_replace('/\D/', '', (string) $this->input('cpf', ''));
        if (strlen($digitos) === 11) {
            $this->merge([
                'cpf' => substr($digitos, 0, 3) . '.' . substr($digitos, 3, 3) . '.' . substr($digitos, 6, 3) . '-' . substr($digitos, 9, 2),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:255'],

            'cpf' => [
                'required',
                'string',
                'max:14',
                function (string $attribute, mixed $value, Closure $fail) {
                    $cpf = preg_replace('/\D/', '', $value);

                    if (strlen($cpf) !== 11 || preg_match('/^(\d)\1{10}$/', $cpf)) {
                        $fail('O CPF informado é inválido.');
                        return;
                    }

                    for ($t = 9; $t < 11; $t++) {
                        $sum = 0;

                        for ($i = 0; $i < $t; $i++) {
                            $sum += (int) $cpf[$i] * (($t + 1) - $i);
                        }

                        $digit = (($sum * 10) % 11) % 10;

                        if ((int) $cpf[$t] !== $digit) {
                            $fail('O CPF informado é inválido.');
                            return;
                        }
                    }
                },
                Rule::unique('alunos', 'cpf')->ignore($this->route('aluno')?->id),
            ],

            'telefone' => ['required', 'string', 'max:20'],
            'objetivo' => ['required', 'string', 'max:255'],
            'restricoes_medicas' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'O nome é obrigatório.',
            'cpf.required' => 'O CPF é obrigatório.',
            'cpf.string' => 'O CPF deve ser uma string.',
            'cpf.max' => 'O CPF deve ter no máximo 14 caracteres.',
            'cpf.unique' => 'Este CPF já está cadastrado.',
            'telefone.required' => 'O telefone é obrigatório.',
            'objetivo.required' => 'O objetivo é obrigatório.',
        ];
    }
}

