<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\HasTimestamps;

#[HasTimestamps]
class Aluno extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'cpf',
        'telefone',
        'objetivo',
        'restricoes_medicas',
    ];

    protected $casts = [
        'cpf' => 'string',
        'telefone' => 'string',
        'objetivo' => 'string',
        'restricoes_medicas' => 'string',
    ];

    public function agendamentos()
    {
        return $this->hasMany(Agendamento::class);
    }
}
