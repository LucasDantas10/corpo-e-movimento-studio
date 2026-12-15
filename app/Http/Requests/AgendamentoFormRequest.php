<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AgendamentoFormRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'aluno_id' => ['required', 'integer', 'exists:alunos,id'],
            'instrutor_id' => ['required', 'integer', 'exists:instrutores,id'],
            'data' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'horario_inicio' => ['required', 'date_format:H:i'],
            'observacoes' => ['nullable', 'string', 'max:2000'],
            'servicos_catalogo' => ['required', 'array', 'min:1'],
            'servicos_catalogo.*' => ['required', 'integer', 'distinct', 'exists:catalogo,id'],
            'produtos_catalogo' => ['nullable', 'array'],
            'produtos_catalogo.*' => ['required', 'integer', 'distinct', 'exists:catalogo,id'],
            'quantidade_produto' => ['nullable', 'array'],
            'quantidade_produto.*' => ['integer', 'min:1'],
            'servicos_catalogo_present' => ['sometimes', 'boolean'],
            'status' => ['sometimes', 'in:pendente,confirmado,concluido,cancelado'],
        ];
    }

    public function messages(): array
    {
        return [
            'aluno_id.required' => 'Selecione um aluno.',
            'aluno_id.exists' => 'O aluno selecionado não existe.',
            'instrutor_id.required' => 'Selecione um instrutor.',
            'instrutor_id.exists' => 'O instrutor selecionado não existe.',
            'data.required' => 'A data é obrigatória.',
            'data.date_format' => 'Informe uma data válida.',
            'data.after_or_equal' => 'Não é permitido agendamento em data passada.',
            'horario_inicio.required' => 'Selecione um horário de início.',
            'horario_inicio.date_format' => 'Informe um horário válido.',
            'servicos_catalogo.required' => 'Selecione pelo menos um serviço.',
            'servicos_catalogo.min' => 'Selecione pelo menos um serviço.',
            'servicos_catalogo.*.exists' => 'Um serviço selecionado não existe.',
        ];
    }
}
