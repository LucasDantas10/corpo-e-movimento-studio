@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">Visão geral</div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Acompanhe os principais números e a rotina do estúdio.</p>
    </div>
    <a href="{{ route('agendamentos.create') }}" class="btn btn-primary">+ Novo agendamento</a>
</div>

<div class="stats-grid">
    <div class="card stat-card">
        <div class="stat-icon">♙</div>
        <div><div class="stat-label">Alunos cadastrados</div><div class="stat-value">{{ $totalAlunos }}</div></div>
    </div>
    <div class="card stat-card">
        <div class="stat-icon">♧</div>
        <div><div class="stat-label">Instrutores</div><div class="stat-value">{{ $totalInstrutores }}</div></div>
    </div>
    <div class="card stat-card">
        <div class="stat-icon">✓</div>
        <div><div class="stat-label">Instrutores ativos</div><div class="stat-value">{{ $instrutoresAtivos }}</div></div>
    </div>
    <div class="card stat-card">
        <div class="stat-icon">▣</div>
        <div><div class="stat-label">Agendamentos hoje</div><div class="stat-value">{{ $agendamentosHoje }}</div></div>
    </div>
</div>

<div class="content-grid">
    <section class="card">
        <div class="section-head">
            <h2 class="section-title">Próximos agendamentos</h2>
            <a class="btn btn-light btn-small" href="{{ route('agendamentos.index') }}">Ver todos</a>
        </div>
        @if($proximosAgendamentos->isEmpty())
            <div class="empty-state"><div class="empty-icon">▣</div>Nenhum agendamento próximo.</div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>Aluno</th><th>Instrutor</th><th>Data</th><th>Horário</th><th>Status</th></tr></thead>
                    <tbody>
                    @foreach($proximosAgendamentos as $agendamento)
                        <tr>
                            <td class="primary-text">{{ $agendamento->aluno?->nome ?? 'Aluno removido' }}</td>
                            <td>{{ $agendamento->instrutor?->nome ?? 'Instrutor removido' }}</td>
                            <td>{{ $agendamento->data?->format('d/m/Y') ?? $agendamento->data }}</td>
                            <td>{{ substr($agendamento->horario_inicio, 0, 5) }}</td>
                            <td><span class="badge badge-{{ $agendamento->status }}">{{ ucfirst($agendamento->status) }}</span></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section class="card">
        <div class="section-head"><h2 class="section-title">Resumo dos agendamentos</h2></div>
        <div class="section-body">
            <div class="detail-item"><div class="detail-label">Pendentes</div><div class="detail-value">{{ $agendamentosPendentes }}</div></div>
            <div class="detail-item"><div class="detail-label">Confirmados</div><div class="detail-value">{{ $agendamentosConfirmados }}</div></div>
            <div class="detail-item"><div class="detail-label">Concluídos</div><div class="detail-value">{{ $agendamentosConcluidos }}</div></div>
            <div class="detail-item"><div class="detail-label">Cancelados</div><div class="detail-value">{{ $agendamentosCancelados }}</div></div>
        </div>
    </section>
</div>

<section class="card" style="margin-top:18px;">
    <div class="section-head"><h2 class="section-title">Serviços mais utilizados</h2></div>
    @if($servicosUtilizados->isEmpty())
        <div class="empty-state">Ainda não há serviços concluídos para exibir.</div>
    @else
        <div class="section-body">
            @foreach($servicosUtilizados as $nome => $quantidade)
                <div style="display:flex;justify-content:space-between;gap:12px;padding:9px 0;border-bottom:1px solid #edf0f5;">
                    <span>{{ $nome }}</span><strong>{{ $quantidade }} utilização(ões)</strong>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection
