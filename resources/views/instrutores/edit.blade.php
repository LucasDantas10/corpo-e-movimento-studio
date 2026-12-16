@extends('layouts.app')

@section('title', 'Instrutor')

@section('content')
<div class="page-heading">
    <div><div class="eyebrow">Cadastros / Equipe</div><h1 class="page-title">Editar instrutor</h1><p class="page-subtitle">Informe os dados profissionais do instrutor.</p></div>
    <a href="{{ route('instrutores.index') }}" class="btn btn-light">Voltar para instrutores</a>
</div>
<form class="card form-card" action="{{ route('instrutores.update', $instrutor) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="form-grid">
        <div class="form-group full">
            <label class="form-label" for="nome">Nome completo</label>
            <input class="field" id="nome" name="nome" required maxlength="255" value="{{ old('nome', $instrutor->nome) }}">
            @error('nome')<span class="error-text">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
            <label class="form-label" for="cpf">CPF</label>
            <input class="field" id="cpf" name="cpf" required maxlength="14" inputmode="numeric" placeholder="000.000.000-00" value="{{ old('cpf', $instrutor->cpf) }}">
            @error('cpf')<span class="error-text">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
            <label class="form-label" for="telefone">Telefone</label>
            <input class="field" id="telefone" name="telefone" type="tel" required maxlength="15" inputmode="numeric" placeholder="(11) 99999-9999" value="{{ old('telefone', $instrutor->telefone) }}">
            @error('telefone')<span class="error-text">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
            <label class="form-label" for="especialidade">Especialidade</label>
            <input class="field" id="especialidade" name="especialidade" required maxlength="255" value="{{ old('especialidade', $instrutor->especialidade) }}">
            @error('especialidade')<span class="error-text">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
            <label class="form-label" for="ativo">Status</label>
            <select class="select" id="ativo" name="ativo">
                <option value="1" @selected((string)old('ativo', $instrutor->exists ? (int)$instrutor->ativo : 1) === '1')>Ativo</option>
                <option value="0" @selected((string)old('ativo', $instrutor->exists ? (int)$instrutor->ativo : 1) === '0')>Inativo</option>
            </select>
            @error('ativo')<span class="error-text">{{ $message }}</span>@enderror
        </div>
    </div>
    <div class="form-actions">
        <a class="btn btn-light" href="{{ route('instrutores.index') }}">Cancelar</a>
        <button class="btn btn-primary" type="submit">Salvar alterações</button>
    </div>
</form>
@endsection
