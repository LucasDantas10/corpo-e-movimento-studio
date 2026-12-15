<?php

namespace App\Http\Controllers;

use App\Http\Requests\AgendamentoFormRequest;
use App\Http\Resources\AgendamentoResource;
use App\Models\Agendamento;
use App\Models\Aluno;
use App\Models\Catalogo;
use App\Models\Instrutor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AgendamentoController extends Controller
{
    public function index(Request $request)
    {
        $query = Agendamento::with(['aluno', 'instrutor', 'catalogo']);
        $status = $request->query('status', '');
        $aluno_id = $request->query('aluno_id', '');
        $instrutor_id = $request->query('instrutor_id', '');
        $data = $request->query('data', '');

        if ($status !== '') $query->where('status', $status);
        if ($aluno_id !== '') $query->where('aluno_id', $aluno_id);
        if ($instrutor_id !== '') $query->where('instrutor_id', $instrutor_id);
        if ($data !== '') $query->whereDate('data', $data);

        $agendamentos = $query->orderByDesc('data')->orderBy('horario_inicio')->paginate(10)->withQueryString();
        if ($request->expectsJson()) return AgendamentoResource::collection($agendamentos);

        $alunos = Aluno::orderBy('nome')->get();
        $instrutores = Instrutor::orderBy('nome')->get();
        return view('agendamentos.index', compact('agendamentos', 'alunos', 'instrutores', 'status', 'aluno_id', 'instrutor_id', 'data'));
    }

    public function create()
    {
        return view('agendamentos.create', [
            'agendamento' => new Agendamento(),
            'alunos' => Aluno::orderBy('nome')->get(),
            'instrutores' => Instrutor::where('ativo', true)->orderBy('nome')->get(),
            'catalogo' => Catalogo::where('tipo', 'servico')->where('ativo', true)->orderBy('nome')->get(),
            'produtos' => Catalogo::where('tipo', 'produto')->where('ativo', true)->orderBy('nome')->get(),
        ]);
    }

    public function store(AgendamentoFormRequest $request)
    {
        $dados = $request->validated();
        $resultado = $this->calcularItens($dados);
        if ($resultado['erro']) return $this->erro($request, $resultado['erro'], 422);

        $instrutor = Instrutor::find($dados['instrutor_id']);
        if (!$instrutor || !$instrutor->ativo) return $this->erro($request, 'Não é possível agendar com instrutor inativo.', 422);

        $fim = $this->calcularFim($dados['data'], $dados['horario_inicio'], $resultado['duracao']);
        if (!$fim) return $this->erro($request, 'O horário escolhido não respeita o funcionamento do estúdio.', 422);
        if ($this->existeConflito($dados['instrutor_id'], $dados['data'], $dados['horario_inicio'], $fim)) {
            return $this->erro($request, 'Horário indisponível para este instrutor.', 409);
        }

        $agendamento = DB::transaction(function () use ($dados, $resultado, $fim) {
            $agendamento = Agendamento::create([
                'aluno_id' => $dados['aluno_id'],
                'instrutor_id' => $dados['instrutor_id'],
                'data' => $dados['data'],
                'horario_inicio' => $dados['horario_inicio'],
                'horario_fim' => $fim,
                'valor_total' => $resultado['total'],
                'status' => $dados['status'] ?? 'pendente',
                'observacoes' => $dados['observacoes'] ?? null,
            ]);
            $agendamento->catalogo()->sync($resultado['itens']);
            return $agendamento;
        });

        if ($request->expectsJson()) {
            $agendamento->load(['aluno', 'instrutor', 'catalogo']);

            // Mantém os valores calculados explicitamente na resposta da API.
            $resposta = (new AgendamentoResource($agendamento))->resolve($request);
            $resposta['horario_fim'] = substr($fim, 0, 5);
            $resposta['valor_total'] = number_format((float) $resultado['total'], 2, '.', '');

            return response()->json(['data' => $resposta], 201);
        }
        return redirect()->route('agendamentos.index')->with('success', 'Agendamento criado com sucesso!');
    }

    public function show(Request $request, Agendamento $agendamento)
    {
        $agendamento->load(['aluno', 'instrutor', 'catalogo']);
        if ($request->expectsJson()) return new AgendamentoResource($agendamento);
        return view('agendamentos.show', compact('agendamento'));
    }

    public function edit(Agendamento $agendamento)
    {
        $agendamento->load('catalogo');
        $alunos = Aluno::orderBy('nome')->get();
        $instrutores = Instrutor::where('ativo', true)->orWhere('id', $agendamento->instrutor_id)->orderBy('nome')->get();
        $catalogo = Catalogo::where('tipo', 'servico')->where('ativo', true)->orderBy('nome')->get();
        $produtos = Catalogo::where('tipo', 'produto')->where('ativo', true)->orderBy('nome')->get();
        return view('agendamentos.edit', compact('agendamento', 'alunos', 'instrutores', 'catalogo', 'produtos'));
    }

    public function update(AgendamentoFormRequest $request, Agendamento $agendamento)
    {
        $dados = $request->validated();
        $resultado = $this->calcularItens($dados);
        if ($resultado['erro']) return $this->erro($request, $resultado['erro'], 422);

        $instrutor = Instrutor::find($dados['instrutor_id']);
        if (!$instrutor || !$instrutor->ativo) return $this->erro($request, 'Não é possível editar para instrutor inativo.', 422);

        $fim = $this->calcularFim($dados['data'], $dados['horario_inicio'], $resultado['duracao']);
        if (!$fim) return $this->erro($request, 'O horário escolhido não respeita o funcionamento do estúdio.', 422);
        if ($this->existeConflito($dados['instrutor_id'], $dados['data'], $dados['horario_inicio'], $fim, $agendamento->id)) {
            return $this->erro($request, 'Horário indisponível para este instrutor.', 409);
        }

        DB::transaction(function () use ($agendamento, $dados, $resultado, $fim) {
            $agendamento->update([
                'aluno_id' => $dados['aluno_id'],
                'instrutor_id' => $dados['instrutor_id'],
                'data' => $dados['data'],
                'horario_inicio' => $dados['horario_inicio'],
                'horario_fim' => $fim,
                'valor_total' => $resultado['total'],
                'status' => $dados['status'] ?? $agendamento->status,
                'observacoes' => $dados['observacoes'] ?? null,
            ]);
            $agendamento->catalogo()->sync($resultado['itens']);
        });

        if ($request->expectsJson()) {
            $agendamento->load(['aluno', 'instrutor', 'catalogo']);
            return new AgendamentoResource($agendamento);
        }
        return redirect()->route('agendamentos.index')->with('success', 'Agendamento atualizado com sucesso!');
    }

    public function confirmar(Request $request, Agendamento $agendamento)
    {
        if ($agendamento->status === 'cancelado') return $this->erro($request, 'Não é possível confirmar um agendamento cancelado.', 422);
        $agendamento->update(['status' => 'confirmado']);
        return $this->respostaStatus($request, $agendamento, 'Agendamento confirmado com sucesso.');
    }

    public function concluir(Request $request, Agendamento $agendamento)
    {
        if ($agendamento->status === 'cancelado') return $this->erro($request, 'Não é possível concluir um agendamento cancelado.', 422);
        $agendamento->update(['status' => 'concluido']);
        return $this->respostaStatus($request, $agendamento, 'Atendimento concluído com sucesso.');
    }

    public function cancelar(Request $request, Agendamento $agendamento)
    {
        $agendamento->update(['status' => 'cancelado']);
        return $this->respostaStatus($request, $agendamento, 'Agendamento cancelado com sucesso.');
    }

    public function destroy(Request $request, Agendamento $agendamento)
    {
        $agendamento->delete();
        if ($request->expectsJson()) return response()->noContent();
        return redirect()->route('agendamentos.index')->with('success', 'Agendamento excluído com sucesso!');
    }

    public function checkAvailability(Request $request)
    {
        $dados = $request->validate([
            'instrutor_id' => ['required', 'integer', 'exists:instrutores,id'],
            'data' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'servicos_catalogo' => ['required', 'array', 'min:1'],
            'servicos_catalogo.*' => ['integer', 'distinct', 'exists:catalogo,id'],
            'agendamento_id' => ['nullable', 'integer', 'exists:agendamentos,id'],
        ], [
            'data.after_or_equal' => 'Não é permitido agendamento em data passada.',
            'servicos_catalogo.required' => 'Selecione pelo menos um serviço.',
        ]);

        $instrutor = Instrutor::find($dados['instrutor_id']);
        if (!$instrutor || !$instrutor->ativo) return response()->json(['available_slots' => [], 'message' => 'Selecione um instrutor ativo.']);

        $servicos = Catalogo::whereIn('id', $dados['servicos_catalogo'])->where('tipo', 'servico')->where('ativo', true)->get();
        if ($servicos->count() !== count($dados['servicos_catalogo']) || $servicos->contains(fn ($s) => !$s->duracao || $s->duracao < 1)) {
            return response()->json(['available_slots' => [], 'message' => 'Um ou mais serviços estão indisponíveis ou sem duração válida.']);
        }

        $duracao = (int) $servicos->sum('duracao');
        $horario = $this->funcionamento($dados['data']);
        if (!$horario) return response()->json(['available_slots' => [], 'message' => 'O estúdio não funciona aos domingos.']);

        $abre = $this->minutos($horario['abre']);
        $fecha = $this->minutos($horario['fecha']);
        $ultimoInicio = $fecha - $duracao;
        $agendamentos = Agendamento::where('instrutor_id', $instrutor->id)
            ->whereDate('data', $dados['data'])->where('status', '!=', 'cancelado')
            ->when(!empty($dados['agendamento_id']), fn ($q) => $q->where('id', '!=', $dados['agendamento_id']))
            ->get(['horario_inicio', 'horario_fim']);

        $slots = [];
        for ($inicio = $abre; $inicio <= $ultimoInicio; $inicio += 10) {
            $fim = $inicio + $duracao;
            $conflito = $agendamentos->contains(function ($item) use ($inicio, $fim) {
                $inicioExistente = $this->minutos(substr((string) $item->horario_inicio, 0, 5));
                $fimExistente = $this->minutos(substr((string) $item->horario_fim, 0, 5));
                return $inicio < $fimExistente && $fim > $inicioExistente;
            });
            if (!$conflito) $slots[] = sprintf('%02d:%02d', intdiv($inicio, 60), $inicio % 60);
        }

        return response()->json([
            'available_slots' => $slots,
            'duration' => $duracao,
            'opening' => $horario['abre'],
            'closing' => $horario['fecha'],
            'message' => $slots ? count($slots) . ' horário(s) disponível(is).' : 'Não há horários disponíveis para os serviços e a data selecionados.',
        ]);
    }

    private function calcularItens(array $dados): array
    {
        $servicoIds = array_values(array_unique($dados['servicos_catalogo'] ?? []));
        $produtoIds = array_values(array_unique($dados['produtos_catalogo'] ?? []));
        if (!$servicoIds) return ['erro' => 'Selecione pelo menos um serviço para definir a duração.', 'duracao' => 0, 'total' => 0, 'itens' => []];

        $servicos = Catalogo::whereIn('id', $servicoIds)->where('tipo', 'servico')->where('ativo', true)->get();
        $produtos = $produtoIds ? Catalogo::whereIn('id', $produtoIds)->where('tipo', 'produto')->where('ativo', true)->get() : collect();
        if ($servicos->count() !== count($servicoIds) || $produtos->count() !== count($produtoIds)) {
            return ['erro' => 'Um ou mais itens selecionados não estão disponíveis no catálogo.', 'duracao' => 0, 'total' => 0, 'itens' => []];
        }

        $itens = [];
        $duracao = 0;
        $total = 0.0;
        foreach ($servicos as $servico) {
            if (!$servico->duracao || $servico->duracao < 1) return ['erro' => 'Um serviço selecionado está sem duração válida.', 'duracao' => 0, 'total' => 0, 'itens' => []];
            $duracao += (int) $servico->duracao;
            $total += (float) $servico->preco;
            $itens[$servico->id] = ['preco' => $servico->preco, 'quantidade' => 1];
        }
        foreach ($produtos as $produto) {
            $quantidade = (int) ($dados['quantidade_produto'][$produto->id] ?? 1);
            if ($quantidade < 1 || ($produto->estoque !== null && $quantidade > $produto->estoque)) {
                return ['erro' => "Quantidade inválida ou estoque insuficiente para {$produto->nome}.", 'duracao' => 0, 'total' => 0, 'itens' => []];
            }
            $total += (float) $produto->preco * $quantidade;
            $itens[$produto->id] = ['preco' => $produto->preco, 'quantidade' => $quantidade];
        }
        return ['erro' => null, 'duracao' => $duracao, 'total' => round($total, 2), 'itens' => $itens];
    }

    private function calcularFim(string $data, string $inicio, int $duracao): ?string
    {
        $funcionamento = $this->funcionamento($data);
        if (!$funcionamento) return null;
        $inicioMinutos = $this->minutos($inicio);
        if (($inicioMinutos % 10) !== 0) return null;
        $fimMinutos = $inicioMinutos + $duracao;
        if ($inicioMinutos < $this->minutos($funcionamento['abre']) || $fimMinutos > $this->minutos($funcionamento['fecha'])) return null;
        return sprintf('%02d:%02d', intdiv($fimMinutos, 60), $fimMinutos % 60);
    }

    private function existeConflito(int|string $instrutorId, string $data, string $inicio, string $fim, ?int $ignorarId = null): bool
    {
        $inicioMin = $this->minutos($inicio);
        $fimMin = $this->minutos($fim);
        return Agendamento::where('instrutor_id', $instrutorId)->whereDate('data', $data)
            ->where('status', '!=', 'cancelado')
            ->when($ignorarId, fn ($q) => $q->where('id', '!=', $ignorarId))
            ->get(['horario_inicio', 'horario_fim'])
            ->contains(fn ($item) => $inicioMin < $this->minutos(substr((string) $item->horario_fim, 0, 5)) && $fimMin > $this->minutos(substr((string) $item->horario_inicio, 0, 5)));
    }

    private function funcionamento(string $data): ?array
    {
        $dia = (int) date('w', strtotime($data));
        if ($dia === 0) return null;
        return $dia === 6 ? ['abre' => '08:00', 'fecha' => '16:00'] : ['abre' => '06:00', 'fecha' => '20:00'];
    }

    private function minutos(string $horario): int
    {
        [$hora, $minuto] = array_map('intval', explode(':', $horario));
        return $hora * 60 + $minuto;
    }

    private function erro(Request $request, string $mensagem, int $status)
    {
        if ($request->expectsJson()) return response()->json(['message' => $mensagem], $status);
        return back()->withInput()->with('error', $mensagem);
    }

    private function respostaStatus(Request $request, Agendamento $agendamento, string $mensagem)
    {
        if ($request->expectsJson()) return new AgendamentoResource($agendamento->load(['aluno', 'instrutor', 'catalogo']));
        return back()->with('success', $mensagem);
    }
}

