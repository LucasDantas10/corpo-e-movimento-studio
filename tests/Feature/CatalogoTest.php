<?php

namespace Tests\Feature;

use App\Models\Catalogo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CatalogoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Sanctum::actingAs(User::factory()->create());
    }

    public function test_cadastra_servico_com_duracao(): void
    {
        $this->postJson('/api/catalogo', ['nome'=>'Pilates','descricao'=>'Aula','tipo'=>'servico','categoria'=>'Pilates','preco'=>100,'duracao'=>50,'ativo'=>true])
            ->assertCreated();
        $this->assertDatabaseHas('catalogo', ['nome'=>'Pilates','duracao'=>50]);
    }

    public function test_servico_sem_duracao_e_rejeitado(): void
    {
        $this->postJson('/api/catalogo', ['nome'=>'Pilates','descricao'=>'Aula','tipo'=>'servico','categoria'=>'Pilates','preco'=>100])
            ->assertUnprocessable()->assertJsonValidationErrors('duracao');
    }

    public function test_produto_sem_estoque_e_rejeitado(): void
    {
        $this->postJson('/api/catalogo', ['nome'=>'Faixa','descricao'=>'Acessório','tipo'=>'produto','categoria'=>'Acessórios','preco'=>20])
            ->assertUnprocessable()->assertJsonValidationErrors('estoque');
    }
}
