@extends('layouts.app')

@section('title', 'Editar aluno')

@section('content')
<div class="page-heading">
    <div><div class="eyebrow">Cadastros / Alunos</div><h1 class="page-title">{{ 'Editar aluno' }}</h1><p class="page-subtitle">Preencha os dados para manter o cadastro atualizado.</p></div>
    <a href="{{ route('alunos.index') }}" class="btn btn-light">Voltar para alunos</a>
</div>

<form class="card form-card" action="{{ route('alunos.update', $aluno) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="form-grid">
        <div class="form-group full">
            <label class="form-label" for="nome">Nome completo</label>
            <input class="field" id="nome" name="nome" type="text" required maxlength="255" value="{{ old('nome', $aluno->nome) }}">
            @error('nome')<span class="error-text">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
            <label class="form-label" for="cpf">CPF</label>
            <input class="field" id="cpf" name="cpf" type="text" required maxlength="14" value="{{ old('cpf', $aluno->cpf) }}" placeholder="000.000.000-00">
            @error('cpf')<span class="error-text">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
            <label class="form-label" for="telefone">Telefone</label>
            <input class="field" id="telefone" name="telefone" type="tel" required maxlength="15" inputmode="numeric" value="{{ old('telefone', $aluno->telefone) }}" placeholder="(11) 99999-9999">
            @error('telefone')<span class="error-text">{{ $message }}</span>@enderror
        </div>
        <div class="form-group full">
            <label class="form-label" for="objetivo">Objetivo</label>
            <textarea class="textarea" id="objetivo" name="objetivo" rows="3" required>{{ old('objetivo', $aluno->objetivo) }}</textarea>
            @error('objetivo')<span class="error-text">{{ $message }}</span>@enderror
        </div>
        <div class="form-group full">
            <label class="form-label" for="restricoes_medicas">Restrições médicas</label>
            <textarea class="textarea" id="restricoes_medicas" name="restricoes_medicas" rows="3">{{ old('restricoes_medicas', $aluno->restricoes_medicas) }}</textarea>
            <span class="form-help">Campo opcional. Registre apenas informações necessárias ao atendimento.</span>
            @error('restricoes_medicas')<span class="error-text">{{ $message }}</span>@enderror
        </div>
    </div>
    <div class="form-actions">
        <a class="btn btn-light" href="{{ route('alunos.index') }}">Cancelar</a>
        <button class="btn btn-primary" type="submit">{{ 'Salvar alterações' }}</button>
    </div>
</form>
@endsection
