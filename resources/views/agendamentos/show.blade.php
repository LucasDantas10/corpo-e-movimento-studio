@extends('layouts.app')

@section('title', 'Detalhes do agendamento')

@section('content')
<div class="page-heading">
    <div><div class="eyebrow">Agenda / Detalhes</div><h1 class="page-title">Agendamento #{{ $agendamento->id }}</h1><p class="page-subtitle">Informações do atendimento agendado.</p></div>
    <div class="actions">
        <a class="btn btn-light" href="{{ route('agendamentos.index') }}">Voltar</a>
        <a class="btn btn-primary" href="{{ route('agendamentos.edit', $agendamento) }}">Editar</a>
    </div>
</div>
<section class="card card-pad">
    <div class="detail-grid">
        <div class="detail-item"><div class="detail-label">Aluno</div><div class="detail-value">{{ $agendamento->aluno?->nome ?? 'Aluno removido' }}</div></div>
        <div class="detail-item"><div class="detail-label">Instrutor</div><div class="detail-value">{{ $agendamento->instrutor?->nome ?? 'Instrutor removido' }}</div></div>
        <div class="detail-item"><div class="detail-label">Data</div><div class="detail-value">{{ $agendamento->data?->format('d/m/Y') ?? $agendamento->data }}</div></div>
        <div class="detail-item"><div class="detail-label">Horário</div><div class="detail-value">{{ substr($agendamento->horario_inicio, 0, 5) }} às {{ substr($agendamento->horario_fim, 0, 5) }}</div></div>
        <div class="detail-item"><div class="detail-label">Status</div><div class="detail-value"><span class="badge badge-{{ $agendamento->status }}">{{ ucfirst($agendamento->status) }}</span></div></div>
        <div class="detail-item"><div class="detail-label">Valor total</div><div class="detail-value">R$ {{ number_format($agendamento->valor_total, 2, ',', '.') }}</div></div>
        <div class="detail-item"><div class="detail-label">Observações</div><div class="detail-value">{{ $agendamento->observacoes ?: 'Nenhuma observação.' }}</div></div>
    </div>
    <div style="margin-top:22px">
        <h2 class="section-title" style="margin-bottom:12px">Itens do atendimento</h2>
        @forelse($agendamento->catalogo as $item)
            <div style="display:flex;justify-content:space-between;gap:12px;padding:10px 0;border-bottom:1px solid #edf0f5">
                <span>{{ $item->nome }} <span class="muted">({{ $item->tipo === 'servico' ? 'Serviço' : 'Produto' }})</span></span>
                <strong>{{ $item->pivot->quantidade }} × R$ {{ number_format($item->pivot->preco, 2, ',', '.') }}</strong>
            </div>
        @empty
            <p class="muted">Nenhum item do catálogo vinculado.</p>
        @endforelse
    </div>
</section>
@endsection
