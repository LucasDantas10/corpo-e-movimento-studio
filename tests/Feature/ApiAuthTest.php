<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_emite_token_sanctum(): void
    {
        $user = User::factory()->create(['email' => 'admin@teste.com', 'password' => bcrypt('senha-segura')]);
        $this->postJson('/api/login', ['email' => $user->email, 'password' => 'senha-segura'])
            ->assertOk()->assertJsonStructure(['token_type', 'token', 'user' => ['id', 'name', 'email']]);
    }

    public function test_api_protegida_exige_token(): void
    {
        $this->getJson('/api/alunos')->assertUnauthorized();
    }
}
