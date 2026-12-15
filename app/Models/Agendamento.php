<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\HasTimestamps;

#[HasTimestamps]
class Agendamento extends Model
{
    use HasFactory;

    protected $fillable = [
        'aluno_id',
        'instrutor_id',
        'data',
        'horario_inicio',
        'horario_fim',
        'valor_total',
        'status',
        'observacoes',
    ];

    protected $casts = [
        'valor_total' => 'decimal:2',
        'data' => 'date',
        'horario_inicio' => 'string',
        'horario_fim' => 'string',
        'status' => 'string',
    ];

    protected $statusesValidos = [
        'pendente',
        'confirmado',
        'concluido',
        'cancelado',
    ];

    public function aluno()
    {
        return $this->belongsTo(Aluno::class);
    }

    public function instrutor()
    {
        return $this->belongsTo(Instrutor::class);
    }

    public function catalogo()
    {
        return $this->belongsToMany(Catalogo::class, 'agendamento_catalogo')
            ->withPivot('preco', 'quantidade');
    }

    public function getStatusClass(): string
    {
        return match($this->status) {
            'pendente' => 'pending',
            'confirmado' => 'confirmed',
            'concluido' => 'completed',
            'cancelado' => 'cancelled',
            default => 'default',
        };
    }

    public function isAtivo(): bool
    {
        return in_array($this->status, ['pendente', 'confirmado', 'concluido']);
    }

    public function isCancelado(): bool
    {
        return $this->status === 'cancelado';
    }

    public function isConcluido(): bool
    {
        return $this->status === 'concluido';
    }
}
