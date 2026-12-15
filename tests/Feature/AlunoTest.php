<?php

namespace Tests\Feature;

use App\Models\Aluno;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AlunoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Sanctum::actingAs(User::factory()->create());
    }

    public function test_cadastra_aluno_com_cpf_valido(): void
    {
        $this->postJson('/api/alunos', ['nome'=>'João Silva','cpf'=>'111.444.777-35','telefone'=>'(11) 98888-1111','objetivo'=>'Condicionamento'])
            ->assertCreated();
        $this->assertDatabaseHas('alunos', ['cpf'=>'111.444.777-35']);
    }

    public function test_rejeita_cpf_invalido(): void
    {
        $this->postJson('/api/alunos', ['nome'=>'João Silva','cpf'=>'123.456.789-00','telefone'=>'(11) 98888-1111','objetivo'=>'Condicionamento'])
            ->assertUnprocessable()->assertJsonValidationErrors('cpf');
    }

    public function test_rejeita_cpf_duplicado(): void
    {
        Aluno::create(['nome'=>'Primeiro','cpf'=>'222.555.999-61','telefone'=>'(11) 98888-1111','objetivo'=>'Condicionamento']);
        $this->postJson('/api/alunos', ['nome'=>'Segundo','cpf'=>'22255599961','telefone'=>'(11) 98888-2222','objetivo'=>'Condicionamento'])
            ->assertUnprocessable()->assertJsonValidationErrors('cpf');
    }
}

