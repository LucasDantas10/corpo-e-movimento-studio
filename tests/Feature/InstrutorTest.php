<?php

namespace Tests\Feature;

use App\Models\Instrutor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class InstrutorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Sanctum::actingAs(User::factory()->create());
    }

    public function test_cadastra_instrutor(): void
    {
        $this->postJson('/api/instrutores', ['nome'=>'Maria Silva','telefone'=>'(11) 98888-1111','especialidade'=>'Pilates','ativo'=>true])
            ->assertCreated();
        $this->assertDatabaseHas('instrutores', ['nome'=>'Maria Silva']);
    }

    public function test_lista_instrutores(): void
    {
        Instrutor::create(['nome'=>'Maria Silva','telefone'=>'(11) 98888-1111','especialidade'=>'Pilates','ativo'=>true]);
        $this->getJson('/api/instrutores')->assertOk()->assertJsonStructure(['data']);
    }
}
