<?php

namespace Database\Seeders;

use App\Models\Aluno;
use App\Models\Agendamento;
use App\Models\Catalogo;
use App\Models\Instrutor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $emailAdministrador = env('ADMIN_EMAIL', 'admin@corpomovimento.com');
        $senhaAdministrador = env('ADMIN_PASSWORD');

        if (!$senhaAdministrador) {
            throw new \RuntimeException('Defina ADMIN_PASSWORD no arquivo .env antes de executar o seeder.');
        }

        User::updateOrCreate(
            ['email' => $emailAdministrador],
            ['name' => 'Administrador', 'password' => Hash::make($senhaAdministrador)]
        );

        $instrutores = [
            ['nome' => 'Maria Silva', 'cpf' => '123.456.789-01', 'telefone' => '(11) 98765-4321', 'especialidade' => 'Pilates', 'ativo' => true],
            ['nome' => 'João Santos', 'cpf' => '234.567.890-12', 'telefone' => '(11) 97654-3210', 'especialidade' => 'Personal Trainer', 'ativo' => true],
            ['nome' => 'Ana Costa', 'cpf' => '345.678.901-23', 'telefone' => '(11) 96543-2109', 'especialidade' => 'Treinamento Funcional', 'ativo' => true],
            ['nome' => 'Carlos Lima', 'cpf' => '456.789.012-34', 'telefone' => '(11) 95432-1098', 'especialidade' => 'Pilates', 'ativo' => false],
        ];
        foreach ($instrutores as $dados) Instrutor::updateOrCreate(['nome' => $dados['nome']], $dados);

        $alunos = [
            ['nome' => 'João Oliveira', 'cpf' => '111.444.777-35', 'telefone' => '(11) 98888-1111', 'objetivo' => 'Melhorar condicionamento físico', 'restricoes_medicas' => null],
            ['nome' => 'Mariana Souza', 'cpf' => '222.555.999-61', 'telefone' => '(11) 98888-2222', 'objetivo' => 'Fortalecimento muscular', 'restricoes_medicas' => 'Evitar exercícios de alto impacto'],
            ['nome' => 'Pedro Almeida', 'cpf' => '444.777.111-07', 'telefone' => '(11) 98888-3333', 'objetivo' => 'Melhorar postura', 'restricoes_medicas' => null],
            ['nome' => 'Beatriz Ferreira', 'cpf' => '777.888.999-41', 'telefone' => '(11) 98888-4444', 'objetivo' => 'Mobilidade e flexibilidade', 'restricoes_medicas' => null],
        ];
        foreach ($alunos as $dados) Aluno::updateOrCreate(['cpf' => $dados['cpf']], $dados);

        $itens = [
            ['nome' => 'Aula de Pilates', 'descricao' => 'Sessão individual de Pilates.', 'tipo' => 'servico', 'categoria' => 'Pilates', 'preco' => 100, 'duracao' => 50, 'estoque' => null, 'ativo' => true],
            ['nome' => 'Treino Personalizado', 'descricao' => 'Treino individual acompanhado por instrutor.', 'tipo' => 'servico', 'categoria' => 'Personal Trainer', 'preco' => 120, 'duracao' => 60, 'estoque' => null, 'ativo' => true],
            ['nome' => 'Avaliação Física', 'descricao' => 'Avaliação inicial de condicionamento físico.', 'tipo' => 'servico', 'categoria' => 'Avaliação', 'preco' => 80, 'duracao' => 30, 'estoque' => null, 'ativo' => true],
            ['nome' => 'Bioimpedância', 'descricao' => 'Avaliação de composição corporal.', 'tipo' => 'servico', 'categoria' => 'Avaliação', 'preco' => 60, 'duracao' => 20, 'estoque' => null, 'ativo' => true],
            ['nome' => 'Faixa Elástica', 'descricao' => 'Acessório para exercícios de resistência.', 'tipo' => 'produto', 'categoria' => 'Acessórios', 'preco' => 25, 'duracao' => null, 'estoque' => 30, 'ativo' => true],
            ['nome' => 'Garrafa Esportiva', 'descricao' => 'Garrafa reutilizável para hidratação.', 'tipo' => 'produto', 'categoria' => 'Acessórios', 'preco' => 35, 'duracao' => null, 'estoque' => 20, 'ativo' => true],
            ['nome' => 'Tapete de Exercícios', 'descricao' => 'Tapete para atividades no solo.', 'tipo' => 'produto', 'categoria' => 'Acessórios', 'preco' => 70, 'duracao' => null, 'estoque' => 12, 'ativo' => true],
        ];
        foreach ($itens as $dados) Catalogo::updateOrCreate(['nome' => $dados['nome']], $dados);

        // Agendamentos de demonstração em horários válidos e sem sobreposição.
        $alunoJoao = Aluno::where('cpf', '111.444.777-35')->first();
        $alunaMariana = Aluno::where('cpf', '222.555.999-61')->first();
        $maria = Instrutor::where('nome', 'Maria Silva')->first();
        $joaoSantos = Instrutor::where('nome', 'João Santos')->first();
        $pilates = Catalogo::where('nome', 'Aula de Pilates')->first();
        $personal = Catalogo::where('nome', 'Treino Personalizado')->first();
        $avaliacao = Catalogo::where('nome', 'Avaliação Física')->first();
        $faixa = Catalogo::where('nome', 'Faixa Elástica')->first();
        $segunda = now()->next('Monday')->toDateString();
        $sextaPassada = now()->previous('Friday')->toDateString();

        $demonstracoes = [
            [$alunoJoao, $maria, $segunda, '09:00', '09:50', $pilates, 'confirmado'],
            [$alunaMariana, $maria, $segunda, '10:00', '11:00', $personal, 'pendente'],
            [$alunoJoao, $joaoSantos, $sextaPassada, '09:00', '09:30', $avaliacao, 'concluido'],
        ];

        foreach ($demonstracoes as [$aluno, $instrutor, $data, $inicio, $fim, $servico, $status]) {
            $agendamento = Agendamento::firstOrCreate(
                ['instrutor_id' => $instrutor->id, 'data' => $data, 'horario_inicio' => $inicio],
                [
                    'aluno_id' => $aluno->id,
                    'horario_fim' => $fim,
                    'valor_total' => $servico->preco + (($servico->id === $pilates->id && $faixa) ? $faixa->preco : 0),
                    'status' => $status,
                ]
            );
            $itensAgendamento = [$servico->id => ['preco' => $servico->preco, 'quantidade' => 1]];
            if ($servico->id === $pilates->id && $faixa) {
                $itensAgendamento[$faixa->id] = ['preco' => $faixa->preco, 'quantidade' => 1];
            }
            $agendamento->catalogo()->sync($itensAgendamento);
        }
    }
}




