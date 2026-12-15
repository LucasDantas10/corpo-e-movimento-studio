@extends('layouts.app')
@section('title', 'Detalhes do instrutor')
@section('content')
<div class="page-heading"><div><div class="eyebrow">Equipe / Detalhes</div><h1 class="page-title">{{ $instrutor->nome }}</h1><p class="page-subtitle">Dados profissionais do instrutor.</p></div><div class="actions"><a class="btn btn-light" href="{{ route('instrutores.index') }}">Voltar</a><a class="btn btn-primary" href="{{ route('instrutores.edit', $instrutor) }}">Editar</a></div></div>
<section class="card card-pad"><div class="detail-grid">
<div class="detail-item"><div class="detail-label">CPF</div><div class="detail-value">{{ $instrutor->cpf ?: 'Não informado' }}</div></div>
<div class="detail-item"><div class="detail-label">Telefone</div><div class="detail-value">{{ $instrutor->telefone }}</div></div>
<div class="detail-item"><div class="detail-label">Especialidade</div><div class="detail-value">{{ $instrutor->especialidade }}</div></div>
<div class="detail-item"><div class="detail-label">Status</div><div class="detail-value"><span class="badge {{ $instrutor->ativo ? 'badge-active' : 'badge-inactive' }}">{{ $instrutor->ativo ? 'Ativo' : 'Inativo' }}</span></div></div>
</div></section>
@endsection
