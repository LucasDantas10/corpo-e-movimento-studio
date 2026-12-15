@extends('layouts.app')

@section('title', 'Catálogo')

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">Serviços e produtos</div>
        <h1 class="page-title">Catálogo</h1>
        <p class="page-subtitle">Organize os serviços oferecidos e os produtos disponíveis.</p>
    </div>

    <a href="{{ route('catalogo.create') }}" class="btn btn-primary">
        + Novo item
    </a>
</div>

<section class="card">
    <div class="toolbar">
        <form method="GET" action="{{ route('catalogo.index') }}" class="filters">
            <input
                class="field"
                type="text"
                name="nome"
                value="{{ $nome }}"
                placeholder="Buscar por nome"
            >

            <select class="select" name="tipo">
                <option value="">Todos os tipos</option>
                <option value="servico" @selected($tipo === 'servico')>Serviço</option>
                <option value="produto" @selected($tipo === 'produto')>Produto</option>
            </select>

            <input
                class="field"
                type="text"
                name="categoria"
                value="{{ $categoria }}"
                placeholder="Categoria"
            >

            <select class="select" name="ativo">
                <option value="">Todos os status</option>
                <option value="true" @selected($ativo === 'true')>Ativo</option>
                <option value="false" @selected($ativo === 'false')>Inativo</option>
            </select>

            <select class="select" name="ordem">
                <option value="nome" @selected($ordem === 'nome')>Ordenar por nome</option>
                <option value="preco_asc" @selected($ordem === 'preco_asc')>Menor preço</option>
                <option value="preco_desc" @selected($ordem === 'preco_desc')>Maior preço</option>
            </select>

            <button class="btn btn-primary" type="submit">Filtrar</button>
            <a class="btn btn-light" href="{{ route('catalogo.index') }}">Limpar</a>
        </form>

        <span class="muted">{{ $itens->total() }} item(ns)</span>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Tipo</th>
                    <th>Categoria</th>
                    <th>Preço</th>
                    <th>Detalhe</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
                @forelse($itens as $item)
                    <tr>
                        <td class="primary-text">{{ $item->nome }}</td>

                        <td>
                            <span class="badge {{ $item->tipo === 'servico' ? 'badge-service' : 'badge-product' }}">
                                {{ $item->tipo === 'servico' ? 'Serviço' : 'Produto' }}
                            </span>
                        </td>

                        <td>{{ $item->categoria ?: '—' }}</td>

                        <td>R$ {{ number_format($item->preco, 2, ',', '.') }}</td>

                        <td>
                            {{ $item->tipo === 'servico'
                                ? (($item->duracao ?? '—') . ' min')
                                : ('Estoque: ' . ($item->estoque ?? '—')) }}
                        </td>

                        <td>
                            <span class="badge {{ $item->ativo ? 'badge-active' : 'badge-inactive' }}">
                                {{ $item->ativo ? 'Ativo' : 'Inativo' }}
                            </span>
                        </td>

                        <td>
                            <div class="actions">
                                <a
                                    class="btn btn-light btn-small"
                                    href="{{ route('catalogo.edit', $item) }}"
                                >
                                    Editar
                                </a>

                                <form
                                    action="{{ route('catalogo.destroy', $item) }}"
                                    method="POST"
                                    onsubmit="return confirm('Deseja realmente excluir este item? Itens usados em agendamentos não podem ser excluídos.');"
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
                                Nenhum item encontrado no catálogo.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        {{ $itens->withQueryString()->onEachSide(1)->links('pagination::simple-tailwind') }}
    </div>
</section>

<style>
    .pagination-wrap {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        margin-top: 20px;
        overflow: hidden;
    }

    .pagination-wrap svg {
        width: 16px !important;
        height: 16px !important;
        display: inline-block;
    }

    .pagination-wrap nav {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .pagination-wrap a,
    .pagination-wrap span {
        font-size: 13px;
    }
</style>
@endsection

