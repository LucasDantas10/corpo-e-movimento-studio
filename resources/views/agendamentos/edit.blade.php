@extends('layouts.app')

@section('title', 'Agendamento')

@section('content')
<div class="page-heading">
    <div><div class="eyebrow">Agenda do estúdio</div><h1 class="page-title">Editar agendamento</h1><p class="page-subtitle">Selecione aluno, instrutor, horário e os itens do atendimento.</p></div>
    <a href="{{ route('agendamentos.index') }}" class="btn btn-light">Voltar para agenda</a>
</div>

<form class="card form-card" action="{{ route('agendamentos.update', $agendamento) }}" method="POST" id="agendamento-form">
    <input type="hidden" id="agendamento_id" value="{{ $agendamento->id }}">
    @csrf
    @method('PUT')
    <input type="hidden" name="servicos_catalogo_present" value="1">
    <div class="form-grid">
        <div class="form-group">
            <label class="form-label" for="aluno_id">Aluno</label>
            <select class="select" name="aluno_id" id="aluno_id" required>
                <option value="">Selecione um aluno</option>
                @foreach($alunos as $aluno)
                    <option value="{{ $aluno->id }}" @selected((string)old('aluno_id', $agendamento->aluno_id) === (string)$aluno->id)>{{ $aluno->nome }}</option>
                @endforeach
            </select>
            @error('aluno_id')<span class="error-text">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
            <label class="form-label" for="instrutor_id">Instrutor</label>
            <select class="select" name="instrutor_id" id="instrutor_id" required>
                <option value="">Selecione um instrutor</option>
                @foreach($instrutores as $instrutor)
                    <option value="{{ $instrutor->id }}" @selected((string)old('instrutor_id', $agendamento->instrutor_id) === (string)$instrutor->id)>{{ $instrutor->nome }} — {{ $instrutor->especialidade }}</option>
                @endforeach
            </select>
            @error('instrutor_id')<span class="error-text">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
            <label class="form-label" for="data">Data</label>
            <input class="field" type="date" name="data" id="data" required min="{{ now()->toDateString() }}" value="{{ old('data', $agendamento->exists ? $agendamento->data?->format('Y-m-d') : '') }}">
            @error('data')<span class="error-text">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
            <label class="form-label" for="horario_inicio">Horário de início</label>
            <select class="select" name="horario_inicio" id="horario_inicio" required disabled>
                <option value="">Selecione instrutor, data e serviço(s)</option>
            </select>
            <span class="form-help">Horários em intervalos de 10 minutos, conforme a duração e a disponibilidade do instrutor.</span>
            @error('horario_inicio')<span class="error-text">{{ $message }}</span>@enderror
            <span id="availability-message" class="form-help" role="status"></span>
        </div>
        <div class="form-group full">
            <label class="form-label">Serviços</label>
            <div class="check-list">
                @forelse($catalogo as $servico)
                    <label class="check-option">
                        <input type="checkbox" name="servicos_catalogo[]" value="{{ $servico->id }}" class="service-check" data-duration="{{ $servico->duracao ?? 0 }}" data-price="{{ $servico->preco }}"
                            @checked($agendamento->exists && $agendamento->catalogo->contains('id', $servico->id))>
                        <span><strong>{{ $servico->nome }}</strong><small>{{ $servico->duracao ?? '—' }} min · R$ {{ number_format($servico->preco, 2, ',', '.') }}</small></span>
                    </label>
                @empty
                    <p class="muted">Nenhum serviço ativo cadastrado no catálogo.</p>
                @endforelse
            </div>
            @error('servicos_catalogo')<span class="error-text">{{ $message }}</span>@enderror
        </div>
        <div class="form-group full">
            <label class="form-label">Produtos opcionais</label>
            <div class="check-list">
                @forelse($produtos as $produto)
                    @php($produtoSelecionado = $agendamento->exists ? $agendamento->catalogo->firstWhere('id', $produto->id) : null)
                    <div class="check-option">
                        <input type="checkbox" name="produtos_catalogo[]" value="{{ $produto->id }}" class="product-check" id="produto-{{ $produto->id }}" data-price="{{ $produto->preco }}" @checked($produtoSelecionado)>
                        <label for="produto-{{ $produto->id }}" style="flex:1;cursor:pointer">
                            <strong>{{ $produto->nome }}</strong><small>R$ {{ number_format($produto->preco, 2, ',', '.') }} · Estoque: {{ $produto->estoque ?? '—' }}</small>
                        </label>
                        <input class="field product-quantity" style="max-width:90px" type="number" min="1" name="quantidade_produto[{{ $produto->id }}]" value="{{ old('quantidade_produto.'.$produto->id, $produtoSelecionado?->pivot?->quantidade ?? 1) }}" data-price="{{ $produto->preco }}" aria-label="Quantidade de {{ $produto->nome }}">
                    </div>
                @empty
                    <p class="muted">Nenhum produto ativo cadastrado no catálogo.</p>
                @endforelse
            </div>
            @error('produtos_catalogo')<span class="error-text">{{ $message }}</span>@enderror
        </div>
        <div class="form-group full">
            <label class="form-label" for="observacoes">Observações</label>
            <textarea class="textarea" name="observacoes" id="observacoes" rows="3">{{ old('observacoes', $agendamento->observacoes) }}</textarea>
            @error('observacoes')<span class="error-text">{{ $message }}</span>@enderror
        </div>
    </div>

    <div class="summary-box" style="margin-top:20px">
        <div style="display:flex;justify-content:space-between;gap:15px;align-items:center;flex-wrap:wrap">
            <div><strong>Resumo do atendimento</strong><p class="form-help" id="summary-details">Selecione serviços e produtos para calcular.</p></div>
            <div class="summary-total" id="summary-total">R$ 0,00</div>
        </div>
    </div>

    <div class="form-actions">
        <a class="btn btn-light" href="{{ route('agendamentos.index') }}">Cancelar</a>
        <button class="btn btn-primary" type="submit">Salvar alterações</button>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const instructorField = document.querySelector('#instrutor_id');
    const dateField = document.querySelector('#data');
    const timeField = document.querySelector('#horario_inicio');
    const messageField = document.querySelector('#availability-message');
    const form = document.querySelector('#agendamento-form');
    const endpoint = @json(route('agendamentos.disponibilidade'));
    const editingId = document.querySelector('#agendamento_id')?.value || '';
    let requestNumber = 0;

    const selectedServices = () =>
        Array.from(document.querySelectorAll('.service-check:checked')).map(input => input.value);

    const selectedDuration = () =>
        Array.from(document.querySelectorAll('.service-check:checked'))
            .reduce((total, input) => total + Number(input.dataset.duration || 0), 0);

    const updateSummary = () => {
        let duration = 0;
        let total = 0;
        let serviceCount = 0;
        let productCount = 0;

        document.querySelectorAll('.service-check:checked').forEach((input) => {
            duration += Number(input.dataset.duration || 0);
            total += Number(input.dataset.price || 0);
            serviceCount++;
        });

        document.querySelectorAll('.product-check:checked').forEach((checkbox) => {
            const quantity = document.querySelector(`[name="quantidade_produto[${checkbox.value}]"]`);
            const count = Math.max(1, Number(quantity?.value || 1));
            total += Number(checkbox.dataset.price || 0) * count;
            productCount += count;
        });

        document.querySelector('#summary-details').textContent =
            `${serviceCount} serviço(s) · ${duration} min · ${productCount} produto(s)`;
        document.querySelector('#summary-total').textContent =
            total.toLocaleString('pt-BR', {style:'currency', currency:'BRL'});
    };

    const loadAvailableTimes = async () => {
        const currentRequest = ++requestNumber;
        const services = selectedServices();
        const previousValue = timeField.value || @json(old('horario_inicio', ''));

        timeField.innerHTML = '<option value="">Carregando horários...</option>';
        timeField.disabled = true;

        if (!instructorField.value || !dateField.value || services.length === 0 || selectedDuration() <= 0) {
            timeField.innerHTML = '<option value="">Selecione instrutor, data e serviço(s)</option>';
            messageField.textContent = 'Escolha pelo menos um serviço para consultar os horários.';
            return;
        }

        messageField.textContent = 'Consultando disponibilidade...';

        const params = new URLSearchParams();
        params.append('instrutor_id', instructorField.value);
        params.append('data', dateField.value);
        services.forEach(id => params.append('servicos_catalogo[]', id));
        if (editingId) params.append('agendamento_id', editingId);

        try {
            const response = await fetch(`${endpoint}?${params.toString()}`, {
                headers: {'Accept': 'application/json'}
            });

            if (!response.ok) {
                throw new Error('Não foi possível consultar os horários.');
            }

            const result = await response.json();
            if (currentRequest !== requestNumber) return;

            const available = result.available_slots || [];
            timeField.innerHTML = '';

            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = available.length
                ? 'Selecione um horário disponível'
                : 'Nenhum horário disponível';
            timeField.appendChild(placeholder);

            available.forEach((time) => {
                const option = document.createElement('option');
                option.value = time;
                option.textContent = time;
                timeField.appendChild(option);
            });

            if (available.includes(previousValue)) {
                timeField.value = previousValue;
            }

            timeField.disabled = available.length === 0;
            messageField.textContent = result.message || '';
        } catch (error) {
            if (currentRequest !== requestNumber) return;
            timeField.innerHTML = '<option value="">Erro ao carregar horários</option>';
            timeField.disabled = true;
            messageField.textContent = error.message;
        }
    };

    document.querySelectorAll('.service-check, .product-check, .product-quantity').forEach((field) => {
        field.addEventListener('change', () => {
            updateSummary();
            if (field.classList.contains('service-check')) loadAvailableTimes();
        });
        field.addEventListener('input', updateSummary);
    });

    instructorField.addEventListener('change', loadAvailableTimes);
    dateField.addEventListener('change', loadAvailableTimes);

    form.addEventListener('submit', (event) => {
        if (!timeField.value) {
            event.preventDefault();
            messageField.textContent = 'Selecione um horário disponível antes de salvar.';
            timeField.focus();
        }
    });

    updateSummary();
    loadAvailableTimes();
});
</script>
@endpush
