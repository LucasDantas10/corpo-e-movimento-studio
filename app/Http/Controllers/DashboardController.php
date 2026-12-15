<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aluno;
use App\Models\Instrutor;
use App\Models\Agendamento;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        $totalAlunos = Aluno::count();
        $totalInstrutores = Instrutor::count();
        $instrutoresAtivos = Instrutor::where('ativo', true)->count();

        $hoje = Carbon::today();
        $agendamentosHoje = Agendamento::where('data', $hoje)->count();
        $agendamentosPendentes = Agendamento::where('status', 'pendente')->count();
        $agendamentosConfirmados = Agendamento::where('status', 'confirmado')->count();
        $agendamentosConcluidos = Agendamento::where('status', 'concluido')->count();
        $agendamentosCancelados = Agendamento::where('status', 'cancelado')->count();

        // Próximos agendamentos
        $proximosAgendamentos = Agendamento::where('data', '>=', $hoje)
            ->where('status', '!=', 'cancelado')
            ->orderBy('data')
            ->orderBy('horario_inicio')
            ->take(5)
            ->with(['aluno', 'instrutor'])
            ->get();

        // Resumo dos serviços mais utilizados
        $servicosUtilizados = Agendamento::where('status', 'concluido')
            ->with(['catalogo'])
            ->get()
            ->flatMap->catalogo
            ->filter->isServico()
            ->groupBy->nome
            ->map->count()
            ->sortByDesc(fn ($count) => $count)
            ->take(5);

        return view('dashboard.index', compact(
            'totalAlunos',
            'totalInstrutores',
            'instrutoresAtivos',
            'agendamentosHoje',
            'agendamentosPendentes',
            'agendamentosConfirmados',
            'agendamentosConcluidos',
            'agendamentosCancelados',
            'proximosAgendamentos',
            'servicosUtilizados'
        ));
    }
}