<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AgendamentoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'aluno' => $this->aluno ? ['id' => $this->aluno->id, 'nome' => $this->aluno->nome] : null,
            'instrutor' => $this->instrutor ? ['id' => $this->instrutor->id, 'nome' => $this->instrutor->nome] : null,
            'itens' => $this->whenLoaded('catalogo', fn () => $this->catalogo->map(fn ($item) => [
                'id' => $item->id,
                'nome' => $item->nome,
                'tipo' => $item->tipo,
                'preco_unitario' => $item->pivot->preco,
                'quantidade' => $item->pivot->quantidade,
            ])),
            'data' => $this->data?->format('Y-m-d') ?? $this->data,
            'horario_inicio' => substr((string) $this->horario_inicio, 0, 5),
            'horario_fim' => substr((string) $this->horario_fim, 0, 5),
            'valor_total' => $this->valor_total,
            'status' => $this->status,
            'observacoes' => $this->observacoes,
            'data_cadastro' => $this->created_at,
        ];
    }
}
