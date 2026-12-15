@extends('layouts.app')

@section('title', 'Agendamentos')

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">Agenda do estúdio</div>
        <h1 class="page-title">Agendamentos</h1>
        <p class="page-subtitle">Consulte horários, atualize status e acompanhe atendimentos.</p>
    </div>

    <a href="{{ route('agendamentos.create') }}" class="btn btn-primary">
        + Novo agendamento
    </a>
</div>

<section class="card">
    <div class="toolbar">
        <form method="GET" action="{{ route('agendamentos.index') }}" class="filters">
            <select class="select" name="status">
                <option value="">Todos os status</option>
                <option value="pendente" @selected($status === 'pendente')>Pendente</option>
                <option value="confirmado" @selected($status === 'confirmado')>Confirmado</option>
                <option value="concluido" @selected($status === 'concluido')>Concluído</option>
                <option value="cancelado" @selected($status === 'cancelado')>Cancelado</option>
            </select>

            <select class="select" name="aluno_id">
                <option value="">Todos os alunos</option>
                @foreach($alunos as $aluno)
                    <option value="{{ $aluno->id }}" @selected((string) $aluno_id === (string) $aluno->id)>
                        {{ $aluno->nome }}
                    </option>
                @endforeach
            </select>

            <select class="select" name="instrutor_id">
                <option value="">Todos os instrutores</option>
                @foreach($instrutores as $instrutor)
                    <option value="{{ $instrutor->id }}" @selected((string) $instrutor_id === (string) $instrutor->id)>
                        {{ $instrutor->nome }}
                    </option>
                @endforeach
            </select>

            <input class="field" type="date" name="data" value="{{ $data }}">

            <button class="btn btn-primary" type="submit">Filtrar</button>

            <a class="btn btn-light" href="{{ route('agendamentos.index') }}">Limpar</a>
        </form>

        <span class="muted">{{ $agendamentos->total() }} agendamento(s)</span>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Aluno</th>
                    <th>Instrutor</th>
                    <th>Data</th>
                    <th>Horário</th>
                    <th>Status</th>
                    <th>Valor</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
                @forelse($agendamentos as $agendamento)
                    <tr>
                        <td class="primary-text">
                            {{ $agendamento->aluno?->nome ?? 'Aluno removido' }}
                        </td>

                        <td>
                            {{ $agendamento->instrutor?->nome ?? 'Instrutor removido' }}
                        </td>

                        <td>
                            {{ $agendamento->data?->format('d/m/Y') ?? $agendamento->data }}
                        </td>

                        <td>
                            {{ substr($agendamento->horario_inicio, 0, 5) }}
                            –
                            {{ substr($agendamento->horario_fim, 0, 5) }}
                        </td>

                        <td>
                            <span class="badge badge-{{ $agendamento->status }}">
                                {{ ucfirst($agendamento->status) }}
                            </span>
                        </td>

                        <td>
                            R$ {{ number_format($agendamento->valor_total, 2, ',', '.') }}
                        </td>

                        <td>
                            <div class="actions">
                                <a class="btn btn-light btn-small" href="{{ route('agendamentos.show', $agendamento) }}">
                                    Ver
                                </a>

                                <a class="btn btn-light btn-small" href="{{ route('agendamentos.edit', $agendamento) }}">
                                    Editar
                                </a>

                                @if($agendamento->status === 'pendente')
                                    <form action="{{ route('agendamentos.confirmar', $agendamento) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-success btn-small" type="submit">
                                            Confirmar
                                        </button>
                                    </form>
                                @endif

                                @if(in_array($agendamento->status, ['pendente', 'confirmado']))
                                    <form
                                        action="{{ route('agendamentos.concluir', $agendamento) }}"
                                        method="POST"
                                        onsubmit="return confirm('Marcar este atendimento como concluído?')"
                                    >
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-light btn-small" type="submit">
                                            Concluir
                                        </button>
                                    </form>

                                    <form
                                        action="{{ route('agendamentos.cancelar', $agendamento) }}"
                                        method="POST"
                                        onsubmit="return confirm('Cancelar este agendamento?')"
                                    >
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-danger btn-small" type="submit">
                                            Cancelar
                                        </button>
                                    </form>
                                @endif

                                <form
                                    action="{{ route('agendamentos.destroy', $agendamento) }}"
                                    method="POST"
                                    onsubmit="return confirm('Excluir permanentemente este agendamento?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-small" type="submit">
                                        Excluir
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                Nenhum agendamento encontrado.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        {{ $agendamentos->withQueryString()->onEachSide(1)->links('pagination::simple-tailwind') }}
    </div>
</section>
@endsection
