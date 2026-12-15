@extends('layouts.app')

@section('title', 'Alunos')

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">Cadastros</div>
        <h1 class="page-title">Alunos</h1>
        <p class="page-subtitle">Gerencie os alunos e acompanhe seus objetivos.</p>
    </div>

    <a href="{{ route('alunos.create') }}" class="btn btn-primary">
        + Novo aluno
    </a>
</div>

<section class="card">
    <div class="toolbar">
        <form method="GET" action="{{ route('alunos.index') }}" class="filters">
            <input
                class="field"
                type="text"
                name="nome"
                value="{{ $nome }}"
                placeholder="Buscar por nome"
            >

            <input
                class="field"
                type="text"
                name="cpf"
                value="{{ $cpf }}"
                placeholder="Buscar por CPF"
            >

            <button class="btn btn-primary" type="submit">
                Filtrar
            </button>

            <a class="btn btn-light" href="{{ route('alunos.index') }}">
                Limpar
            </a>
        </form>

        <span class="muted">{{ $alunos->total() }} aluno(s)</span>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>CPF</th>
                    <th>Telefone</th>
                    <th>Objetivo</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
                @forelse($alunos as $aluno)
                    <tr>
                        <td>
                            <span class="primary-text">{{ $aluno->nome }}</span>
                        </td>

                        <td>{{ $aluno->cpf }}</td>

                        <td>{{ $aluno->telefone }}</td>

                        <td>
                            {{ \Illuminate\Support\Str::limit($aluno->objetivo, 48) }}
                        </td>

                        <td>
                            <div class="actions">
                                <a
                                    class="btn btn-light btn-small"
                                    href="{{ route('alunos.edit', $aluno) }}"
                                >
                                    Editar
                                </a>

                                <form
                                    action="{{ route('alunos.destroy', $aluno) }}"
                                    method="POST"
                                    onsubmit="return confirm('Deseja realmente excluir este aluno? Agendamentos vinculados impedem a exclusão.');"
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
                        <td colspan="5">
                            <div class="empty-state">
                                Nenhum aluno encontrado com esses filtros.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        {{ $alunos->withQueryString()->onEachSide(1)->links('pagination::simple-tailwind') }}
    </div>
</section>
@endsection
