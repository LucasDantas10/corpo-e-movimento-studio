<?php

namespace Tests\Feature;

use App\Models\Agendamento;
use App\Models\Aluno;
use App\Models\Catalogo;
use App\Models\Instrutor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AgendamentoTest extends TestCase
{
    use RefreshDatabase;

    protected Aluno $aluno;
    protected Instrutor $instrutor;
    protected Catalogo $servico;

    protected function setUp(): void
    {
        parent::setUp();
        Sanctum::actingAs(User::factory()->create());
        $this->aluno = Aluno::create(['nome' => 'Aluno Teste', 'cpf' => '111.444.777-35', 'telefone' => '(11) 98888-1111', 'objetivo' => 'Condicionamento']);
        $this->instrutor = Instrutor::create(['nome' => 'Instrutor Teste', 'cpf' => '987.654.321-00', 'telefone' => '(11) 97777-1111', 'especialidade' => 'Pilates', 'ativo' => true]);
        $this->servico = Catalogo::create(['nome' => 'Pilates 50 min', 'descricao' => 'Sessão de Pilates', 'tipo' => 'servico', 'categoria' => 'Pilates', 'preco' => 100, 'duracao' => 50, 'ativo' => true]);
    }

    public function test_api_cria_agendamento_calculando_fim_e_total(): void
    {
        $data = now()->next('Monday')->format('Y-m-d');
        $response = $this->postJson('/api/agendamentos', [
            'aluno_id' => $this->aluno->id,
            'instrutor_id' => $this->instrutor->id,
            'data' => $data,
            'horario_inicio' => '09:00',
            'servicos_catalogo' => [$this->servico->id],
        ]);
        $response->assertCreated()->assertJsonPath('data.horario_fim', '09:50')->assertJsonPath('data.valor_total', '100.00');
    }

    public function test_nao_permite_agendamento_em_domingo(): void
    {
        $domingo = now()->next('Sunday')->format('Y-m-d');
        $this->postJson('/api/agendamentos', [
            'aluno_id' => $this->aluno->id, 'instrutor_id' => $this->instrutor->id,
            'data' => $domingo, 'horario_inicio' => '09:00', 'servicos_catalogo' => [$this->servico->id],
        ])->assertUnprocessable();
    }

    public function test_nao_permite_servico_que_ultrapassa_fechamento(): void
    {
        $data = now()->next('Monday')->format('Y-m-d');
        $this->postJson('/api/agendamentos', [
            'aluno_id' => $this->aluno->id, 'instrutor_id' => $this->instrutor->id,
            'data' => $data, 'horario_inicio' => '19:30', 'servicos_catalogo' => [$this->servico->id],
        ])->assertUnprocessable();
    }

    public function test_bloqueia_sobreposicao_para_o_mesmo_instrutor(): void
    {
        $data = now()->next('Monday')->format('Y-m-d');
        $this->postJson('/api/agendamentos', [
            'aluno_id' => $this->aluno->id, 'instrutor_id' => $this->instrutor->id,
            'data' => $data, 'horario_inicio' => '09:00', 'servicos_catalogo' => [$this->servico->id],
        ])->assertCreated();
        $this->postJson('/api/agendamentos', [
            'aluno_id' => $this->aluno->id, 'instrutor_id' => $this->instrutor->id,
            'data' => $data, 'horario_inicio' => '09:30', 'servicos_catalogo' => [$this->servico->id],
        ])->assertStatus(409);
    }


    public function test_disponibilidade_retorna_intervalos_de_dez_minutos(): void
    {
        $data = now()->next('Monday');
        $response = $this->getJson('/api/agendamentos/disponibilidade?' . http_build_query([
            'instrutor_id' => $this->instrutor->id,
            'data' => $data->format('Y-m-d'),
            'servicos_catalogo' => [$this->servico->id],
        ]));
        $response->assertOk()->assertJsonStructure(['available_slots', 'duration', 'opening', 'closing']);
        $slots = $response->json('available_slots');
        $this->assertContains('06:00', $slots);
        $this->assertNotContains('19:30', $slots);
        foreach ($slots as $slot) $this->assertSame(0, ((int) substr($slot, 0, 2) * 60 + (int) substr($slot, 3, 2)) % 10);
    }


    public function test_sabado_respeita_abertura_e_fechamento(): void
    {
        $sabado = now()->next('Saturday')->format('Y-m-d');
        $base = ['aluno_id' => $this->aluno->id, 'instrutor_id' => $this->instrutor->id, 'data' => $sabado, 'servicos_catalogo' => [$this->servico->id]];
        $this->postJson('/api/agendamentos', $base + ['horario_inicio' => '07:50'])->assertUnprocessable();
        $this->postJson('/api/agendamentos', $base + ['horario_inicio' => '15:30'])->assertUnprocessable();
    }

    public function test_inicio_deve_respeitar_intervalos_de_dez_minutos(): void
    {
        $this->postJson('/api/agendamentos', [
            'aluno_id' => $this->aluno->id, 'instrutor_id' => $this->instrutor->id,
            'data' => now()->next('Monday')->format('Y-m-d'), 'horario_inicio' => '09:03',
            'servicos_catalogo' => [$this->servico->id],
        ])->assertUnprocessable();
    }

    public function test_valor_total_inclui_produtos_e_quantidades(): void
    {
        $produto = Catalogo::create(['nome'=>'Faixa Teste','descricao'=>'Acessório','tipo'=>'produto','categoria'=>'Acessórios','preco'=>25,'estoque'=>5,'ativo'=>true]);
        $this->postJson('/api/agendamentos', [
            'aluno_id' => $this->aluno->id, 'instrutor_id' => $this->instrutor->id,
            'data' => now()->next('Monday')->format('Y-m-d'), 'horario_inicio' => '09:00',
            'servicos_catalogo' => [$this->servico->id], 'produtos_catalogo' => [$produto->id],
            'quantidade_produto' => [$produto->id => 2],
        ])->assertCreated()->assertJsonPath('data.valor_total', '150.00');
    }

    public function test_data_passada_e_rejeitada(): void
    {
        $this->postJson('/api/agendamentos', [
            'aluno_id' => $this->aluno->id, 'instrutor_id' => $this->instrutor->id,
            'data' => now()->subDay()->format('Y-m-d'), 'horario_inicio' => '09:00', 'servicos_catalogo' => [$this->servico->id],
        ])->assertUnprocessable()->assertJsonValidationErrors('data');
    }
}




