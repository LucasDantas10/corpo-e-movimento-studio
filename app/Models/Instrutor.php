<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\HasTimestamps;

#[HasTimestamps]
class Instrutor extends Model
{
    use HasFactory;

    protected $table = 'instrutores';

    protected $fillable = [
        'nome',
        'cpf',
        'telefone',
        'especialidade',
        'ativo',
    ];

    protected $casts = [
        'cpf' => 'string',
        'telefone' => 'string',
        'especialidade' => 'string',
        'ativo' => 'boolean',
    ];

    public function agendamentos()
    {
        return $this->hasMany(Agendamento::class);
    }
}
