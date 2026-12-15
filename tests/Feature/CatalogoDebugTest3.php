<?php

namespace Tests\Feature;

use App\Models\Catalogo;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;

class CatalogoDebugTest3 extends TestCase
{
    use RefreshDatabase;

    public function test_debug_put_full()
    {
        // Create a catalog item
        $item = Catalogo::create([
            'nome' => 'DebugUpdateTest',
            'descricao' => 'For debug',
            'preco' => 50.00,
            'tipo' => 'produto',
            'estoque' => 10,
        ]);

        \Log::info('Item created ID:', [$item->id]);

        // Make the PUT request
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->getToken(),
        ])->put("http://127.0.0.1:8000/api/catalogo/{$item->id}", [
            'nome' => 'DebugUpdated',
            'preco' => 75.50,
            'tipo' => 'produto',
            'estoque' => 25,
        ]);

        $status = $response->status();
        \Log::info('PUT status:', [$status]);
        
        // Try to get response content as string safely
        try {
            $content = $response->content();
            \Log::info('Response content:', [substr($content, 0, 200)]);
        } catch (\Exception $e) {
            \Log::info('Could not get content:', [$e->getMessage()]);
        }

        // Check DB immediately
        $dbItem = Catalogo::find($item->id);
        \Log::info('DB item after PUT:', [
            'id' => $dbItem?->id,
            'nome' => $dbItem?->nome,
            'preco' => $dbItem?->preco,
            'estoque' => $dbItem?->estoque,
        ]);

        // Assert 302
        $this->assertEquals(302, $status, "Expected 302, got {$status}");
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