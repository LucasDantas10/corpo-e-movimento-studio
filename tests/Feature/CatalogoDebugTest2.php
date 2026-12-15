<?php

namespace Tests\Feature;

use App\Models\Catalogo;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;

class CatalogoDebugTest2 extends TestCase
{
    use RefreshDatabase;

    public function test_debug_update_with_dump()
    {
        // First create an item - use a unique name to avoid conflicts
        $item = Catalogo::create([
            'nome' => 'UniqueItemForUpdateTest',
            'descricao' => 'For update testing',
            'preco' => 50.00,
            'tipo' => 'produto',
            'estoque' => 10,
        ]);

        \Log::info('Created item:', [$item->id, $item->nome, $item->preco]);

        // Try to update via API
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->getToken(),
        ])->put("http://127.0.0.1:8000/api/catalogo/{$item->id}", [
            'nome' => 'UniqueItemUpdated',
            'descricao' => 'Updated description',
            'preco' => 99.99,
            'tipo' => 'produto',
            'estoque' => 20,
        ]);

        $status = $response->status();
        \Log::info('PUT status:', [$status]);
        \Log::info('Location header:', [$response->headers->get('Location')]);

        // Even if 302, check DB immediately
        $checkItem = Catalogo::find($item->id);
        \Log::info('DB after PUT:', [
            'id' => $checkItem?->id,
            'nome' => $checkItem?->nome,
            'preco' => $checkItem?->preco,
            'estoque' => $checkItem?->estoque,
        ]);

        // The test should at least see 302
        $this->assertEquals(302, $status, "Expected 302 but got {$status}");
    }

    protected function getToken()
    {
        User::firstOrCreate(
            ['email' => 'admin@corpomovimento.com'],
            ['name' => 'Administrador de Teste', 'password' => Hash::make('password')]
        );

        $loginResponse = $this->postJson('http://127.0.0.1:8000/api/login', [
            'email' => 'admin@corpomovimento.com',
            'password' => 'password',
        ]);
        $data = $loginResponse->json();
        return $data['token'] ?? $data['access_token'] ?? null;
    }
}