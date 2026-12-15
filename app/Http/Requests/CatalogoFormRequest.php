<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CatalogoFormRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:255'],
            'tipo' => ['required', 'in:produto,servico'],
            'descricao' => ['required', 'string', 'max:2000'],
            'categoria' => ['required', 'string', 'max:255'],
            'preco' => ['required', 'numeric', 'gt:0'],
            'duracao' => ['required_if:tipo,servico', 'nullable', 'integer', 'min:1'],
            'estoque' => ['required_if:tipo,produto', 'nullable', 'integer', 'min:0'],
            'ativo' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'O nome é obrigatório.',
            'tipo.required' => 'Selecione o tipo do item.',
            'tipo.in' => 'O tipo deve ser produto ou serviço.',
            'descricao.required' => 'A descrição é obrigatória.',
            'categoria.required' => 'A categoria é obrigatória.',
            'preco.required' => 'O preço é obrigatório.',
            'preco.numeric' => 'O preço deve ser numérico.',
            'preco.gt' => 'O preço deve ser maior que zero.',
            'duracao.required_if' => 'Informe a duração do serviço em minutos.',
            'duracao.integer' => 'A duração deve ser um número inteiro.',
            'duracao.min' => 'A duração deve ser de pelo menos 1 minuto.',
            'estoque.required_if' => 'Informe a quantidade em estoque do produto.',
            'estoque.integer' => 'O estoque deve ser um número inteiro.',
            'estoque.min' => 'O estoque não pode ser negativo.',
        ];
    }
}
