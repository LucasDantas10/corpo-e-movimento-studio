<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\HasTimestamps;

#[HasTimestamps]
class Catalogo extends Model
{
    use HasFactory;

    protected $table = 'catalogo';

    protected $fillable = [
        'nome',
        'descricao',
        'tipo',
        'categoria',
        'preco',
        'duracao',
        'estoque',
        'ativo',
    ];

    protected $casts = [
        'preco' => 'decimal:2',
        'duracao' => 'integer',
        'estoque' => 'integer',
        'ativo' => 'boolean',
    ];

    public function agendamentos()
    {
        return $this->belongsToMany(Agendamento::class, 'agendamento_catalogo')
            ->withPivot('preco', 'quantidade');
    }

    public function isServico(): bool
    {
        return $this->tipo === 'servico';
    }

    public function isProduto(): bool
    {
        return $this->tipo === 'produto';
    }

    public function getDescricaoFormatada(): string
    {
        if ($this->descricao) {
            return $this->descricao;
        }

        if ($this->isServico()) {
            return "Serviço: {$this->nome} ({$this->duracao} min)";
        }

        return "Produto: {$this->nome}";
    }
}
