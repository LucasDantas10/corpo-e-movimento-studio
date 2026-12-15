@extends('layouts.app')
@section('title', 'Detalhes do aluno')
@section('content')
<div class="page-heading"><div><div class="eyebrow">Alunos / Detalhes</div><h1 class="page-title">{{ $aluno->nome }}</h1><p class="page-subtitle">Dados cadastrais do aluno.</p></div><div class="actions"><a class="btn btn-light" href="{{ route('alunos.index') }}">Voltar</a><a class="btn btn-primary" href="{{ route('alunos.edit', $aluno) }}">Editar</a></div></div>
<section class="card card-pad"><div class="detail-grid">
<div class="detail-item"><div class="detail-label">CPF</div><div class="detail-value">{{ $aluno->cpf }}</div></div>
<div class="detail-item"><div class="detail-label">Telefone</div><div class="detail-value">{{ $aluno->telefone }}</div></div>
<div class="detail-item"><div class="detail-label">Objetivo</div><div class="detail-value">{{ $aluno->objetivo }}</div></div>
<div class="detail-item"><div class="detail-label">Restrições médicas</div><div class="detail-value">{{ $aluno->restricoes_medicas ?: 'Não informado' }}</div></div>
</div></section>
@endsection
