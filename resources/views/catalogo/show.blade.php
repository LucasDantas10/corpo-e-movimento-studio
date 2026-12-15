@extends('layouts.app')
@section('title', 'Detalhes do item')
@section('content')
<div class="page-heading"><div><div class="eyebrow">Catálogo / Detalhes</div><h1 class="page-title">{{ $item->nome }}</h1><p class="page-subtitle">Informações do item cadastrado.</p></div><div class="actions"><a class="btn btn-light" href="{{ route('catalogo.index') }}">Voltar</a><a class="btn btn-primary" href="{{ route('catalogo.edit', $item) }}">Editar</a></div></div>
<section class="card card-pad"><div class="detail-grid">
<div class="detail-item"><div class="detail-label">Tipo</div><div class="detail-value">{{ $item->tipo === 'servico' ? 'Serviço' : 'Produto' }}</div></div>
<div class="detail-item"><div class="detail-label">Categoria</div><div class="detail-value">{{ $item->categoria ?: 'Não informada' }}</div></div>
<div class="detail-item"><div class="detail-label">Preço</div><div class="detail-value">R$ {{ number_format($item->preco, 2, ',', '.') }}</div></div>
<div class="detail-item"><div class="detail-label">Status</div><div class="detail-value">{{ $item->ativo ? 'Ativo' : 'Inativo' }}</div></div>
<div class="detail-item"><div class="detail-label">{{ $item->tipo === 'servico' ? 'Duração' : 'Estoque' }}</div><div class="detail-value">{{ $item->tipo === 'servico' ? (($item->duracao ?? '—').' min') : ($item->estoque ?? '—') }}</div></div>
<div class="detail-item"><div class="detail-label">Descrição</div><div class="detail-value">{{ $item->descricao ?: 'Não informada' }}</div></div>
</div></section>
@endsection
