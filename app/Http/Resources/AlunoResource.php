<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AlunoResource extends JsonResource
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
            'cpf' => $this->cpf,
            'telefone' => $this->telefone,
            'objetivo' => $this->objetivo,
            'restricoes_medicas' => $this->restricoes_medicas,
            'data_cadastro' => $this->created_at,
            'data_atualizacao' => $this->updated_at,
        ];
    }
}