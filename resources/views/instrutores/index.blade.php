@extends('layouts.app')

@section('title', 'Instrutores')

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">Equipe</div>
        <h1 class="page-title">Instrutores</h1>
        <p class="page-subtitle">Gerencie os profissionais e suas especialidades.</p>
    </div>

    <a href="{{ route('instrutores.create') }}" class="btn btn-primary">
        + Novo instrutor
    </a>
</div>

<section class="card">
    <div class="toolbar">
        <form method="GET" action="{{ route('instrutores.index') }}" class="filters">
            <input
                class="field"
                type="text"
                name="nome"
                value="{{ $nome }}"
                placeholder="Buscar por nome"
            >

            <select class="select" name="status">
                <option value="">Todos os status</option>
                <option value="ativo" @selected($status === 'ativo')>Ativo</option>
                <option value="inativo" @selected($status === 'inativo')>Inativo</option>
            </select>

            <button class="btn btn-primary" type="submit">Filtrar</button>

            <a class="btn btn-light" href="{{ route('instrutores.index') }}">Limpar</a>
        </form>

        <span class="muted">{{ $instrutores->total() }} instrutor(es)</span>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Especialidade</th>
                    <th>Telefone</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
                @forelse($instrutores as $instrutor)
                    <tr>
                        <td class="primary-text">{{ $instrutor->nome }}</td>

                        <td>{{ $instrutor->especialidade }}</td>

                        <td>{{ $instrutor->telefone }}</td>

                        <td>
                            <span class="badge {{ $instrutor->ativo ? 'badge-active' : 'badge-inactive' }}">
                                {{ $instrutor->ativo ? 'Ativo' : 'Inativo' }}
                            </span>
                        </td>

                        <td>
                            <div class="actions">
                                <a
                                    class="btn btn-light btn-small"
                                    href="{{ route('instrutores.edit', $instrutor) }}"
                                >
                                    Editar
                                </a>

                                <form
                                    action="{{ route('instrutores.destroy', $instrutor) }}"
                                    method="POST"
                                    onsubmit="return confirm('Deseja realmente excluir este instrutor? Instrutores com agendamentos vinculados não podem ser excluídos.');"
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
                                Nenhum instrutor encontrado.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        {{ $instrutores->withQueryString()->onEachSide(1)->links('pagination::simple-tailwind') }}
    </div>
</section>
@endsection
