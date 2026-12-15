<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CatalogoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'descricao' => $this->descricao,
            'tipo' => $this->tipo,
            'categoria' => $this->categoria,
            'preco' => $this->preco,
            'duracao' => $this->duracao,
            'estoque' => $this->estoque,
            'ativo' => $this->ativo,
            'data_cadastro' => $this->created_at,
            'data_atualizacao' => $this->updated_at,
        ];
    }
}