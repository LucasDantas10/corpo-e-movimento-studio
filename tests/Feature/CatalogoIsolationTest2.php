<?php

namespace Tests\Feature;

use App\Models\Catalogo;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;

class CatalogoIsolationTest2 extends TestCase
{
    use RefreshDatabase;

    public function test_update_works_in_isolation()
    {
        // Create catalog item
        $item = Catalogo::create([
            'nome' => 'UpdateTestItem',
            'descricao' => 'Teste de atualização',
            'preco' => 50.00,
            'tipo' => 'produto',
            'estoque' => 10,
        ]);

        \Log::info('Item created, ID:', [$item->id]);

        // PUT request to update
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->getToken(),
        ])->put("http://127.0.0.1:8000/api/catalogo/{$item->id}", [
            'nome' => 'UpdateTestItemUpdated',
            'preco' => 75.00,
            'tipo' => 'produto',
            'estoque' => 20,
        ]);

        $status = $response->status();
        \Log::info('PUT status:', [$status]);

        // Check DB immediately
        $dbItem = Catalogo::find($item->id);
        \Log::info('DB item after PUT - nome:', [$dbItem?->nome], 'preco:', [$dbItem?->preco]);

        // Assert 302
        $this->assertEquals(302, $status, "Expected 302, got {$status}");
        
        // Assert DB updated
        $this->assertDatabaseHas('catalogo', [
            'id' => $item->id,
            'nome' => 'UpdateTestItemUpdated',
            'preco' => 75.00,
        ]);
    }

    public function test_delete_works_with_item_having_no_agendamentos()
    {
        // Create a catalog item that has NO agendamentos linked
        // Use a unique name that won't be in the seed data
        $item = Catalogo::create([
            'nome' => 'DeleteAloneItem_UniqueXYZ',
            'descricao' => 'Item sem agendamentos para teste',
            'preco' => 10.00,
            'tipo' => 'produto',
            'estoque' => 5,
            'ativo' => true,
        ]);

        \Log::info('Item for delete, ID:', [$item->id]);

        // DELETE request
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->getToken(),
        ])->delete("http://127.0.0.1:8000/api/catalogo/{$item->id}");

        $status = $response->status();
        \Log::info('DELETE status:', [$status]);
        \Log::info('Location:', [$response->headers->get('Location')]);

        // Check DB - item should be deleted
        $exists = Catalogo::where('id', $item->id)->exists();
        \Log::info('Item exists after delete:', [$exists]);

        // Assert 302
        $this->assertEquals(302, $status, "Expected 302, got {$status}");
        
        // Assert DB item removed
        $this->assertDatabaseMissing('catalogo', ['id' => $item->id]);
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