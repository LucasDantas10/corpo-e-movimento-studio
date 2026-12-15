@extends('layouts.app')

@section('title', 'Item do catálogo')

@section('content')
<div class="page-heading">
    <div><div class="eyebrow">Catálogo</div><h1 class="page-title">Editar item</h1><p class="page-subtitle">Cadastre serviços e produtos oferecidos pelo estúdio.</p></div>
    <a href="{{ route('catalogo.index') }}" class="btn btn-light">Voltar para catálogo</a>
</div>
<form class="card form-card" action="{{ route('catalogo.update', $item) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="form-grid">
        <div class="form-group full">
            <label class="form-label" for="nome">Nome</label>
            <input class="field" id="nome" name="nome" required maxlength="255" value="{{ old('nome', $item->nome) }}">
            @error('nome')<span class="error-text">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
            <label class="form-label" for="tipo">Tipo</label>
            <select class="select" id="tipo" name="tipo" required>
                <option value="">Selecione</option>
                <option value="servico" @selected(old('tipo', $item->tipo) === 'servico')>Serviço</option>
                <option value="produto" @selected(old('tipo', $item->tipo) === 'produto')>Produto</option>
            </select>
            @error('tipo')<span class="error-text">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
            <label class="form-label" for="preco">Preço (R$)</label>
            <input class="field" id="preco" name="preco" type="number" step="0.01" min="0.01" required value="{{ old('preco', $item->preco) }}">
            @error('preco')<span class="error-text">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
            <label class="form-label" for="categoria">Categoria</label>
            <input class="field" id="categoria" name="categoria" maxlength="255" required value="{{ old('categoria', $item->categoria) }}">
            @error('categoria')<span class="error-text">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
            <label class="form-label" for="ativo">Status</label>
            <select class="select" id="ativo" name="ativo">
                <option value="1" @selected((string)old('ativo', $item->exists ? (int)$item->ativo : 1) === '1')>Ativo</option>
                <option value="0" @selected((string)old('ativo', $item->exists ? (int)$item->ativo : 1) === '0')>Inativo</option>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label" for="duracao">Duração em minutos (serviço)</label>
            <input class="field" id="duracao" name="duracao" type="number" min="1" value="{{ old('duracao', $item->duracao) }}">
            @error('duracao')<span class="error-text">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
            <label class="form-label" for="estoque">Estoque (produto)</label>
            <input class="field" id="estoque" name="estoque" type="number" min="0" value="{{ old('estoque', $item->estoque) }}">
            @error('estoque')<span class="error-text">{{ $message }}</span>@enderror
        </div>
        <div class="form-group full">
            <label class="form-label" for="descricao">Descrição</label>
            <textarea class="textarea" id="descricao" name="descricao" rows="3" required>{{ old('descricao', $item->descricao) }}</textarea>
            @error('descricao')<span class="error-text">{{ $message }}</span>@enderror
        </div>
    </div>
    <div class="form-actions">
        <a class="btn btn-light" href="{{ route('catalogo.index') }}">Cancelar</a>
        <button class="btn btn-primary" type="submit">Salvar alterações</button>
    </div>
</form>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const tipo = document.querySelector('#tipo');
    const duracao = document.querySelector('#duracao');
    const estoque = document.querySelector('#estoque');
    const atualizar = () => {
        duracao.required = tipo.value === 'servico';
        estoque.required = tipo.value === 'produto';
    };
    tipo.addEventListener('change', atualizar);
    atualizar();
});
</script>
@endpush
@endsection
