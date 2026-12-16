<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Painel') | Corpo & Movimento Studio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
<div class="app-shell">
    <header class="topbar">
        <a class="brand" href="{{ route('dashboard') }}">
            <span class="brand-mark">CM</span>
            <span>Corpo & Movimento</span>
        </a>

        <div class="topbar-right">
            @auth
                <span>Olá, <strong class="user-name">Administrador</strong></span>
                <form class="logout-form" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-light btn-small" type="submit">Sair</button>
                </form>
            @endauth
        </div>
    </header>

    <div class="app-body">
        <aside class="sidebar">
            <div class="sidebar-heading">
                <strong>Estúdio de treinamento</strong>
                <span>Personal Training e Pilates</span>
            </div>

            <div class="nav-label">Menu principal</div>

            <nav class="nav-list" aria-label="Navegação principal">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <span class="nav-icon">▦</span> Dashboard
                </a>

                <a class="nav-link {{ request()->routeIs('alunos.*') ? 'active' : '' }}" href="{{ route('alunos.index') }}">
                    <span class="nav-icon">♙</span> Alunos
                </a>

                <a class="nav-link {{ request()->routeIs('instrutores.*') ? 'active' : '' }}" href="{{ route('instrutores.index') }}">
                    <span class="nav-icon">♧</span> Instrutores
                </a>

                <a class="nav-link {{ request()->routeIs('catalogo.*') ? 'active' : '' }}" href="{{ route('catalogo.index') }}">
                    <span class="nav-icon">▤</span> Catálogo
                </a>

                <a class="nav-link {{ request()->routeIs('agendamentos.*') ? 'active' : '' }}" href="{{ route('agendamentos.index') }}">
                    <span class="nav-icon">▣</span> Agendamentos
                </a>
            </nav>

            <div class="sidebar-foot">
                Corpo & Movimento Studio<br>
                Gestão do estúdio
            </div>
        </aside>

        <main class="main-area">
            @if (session('success'))
                <div class="alert alert-success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <strong>Confira os campos abaixo:</strong>
                    <ul style="margin:6px 0 0 18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Formata telefones nos formulários de alunos e instrutores.
    document.querySelectorAll('.form-card input[name="telefone"]').forEach((field) => {
        const formatPhone = (value) => {
            const digits = value.replace(/\D/g, '').slice(0, 11);
            if (digits.length === 0) return '';
            if (digits.length <= 2) return `(${digits}`;
            if (digits.length <= 6) return `(${digits.slice(0, 2)}) ${digits.slice(2)}`;
            if (digits.length <= 10) return `(${digits.slice(0, 2)}) ${digits.slice(2, 6)}-${digits.slice(6)}`;
            return `(${digits.slice(0, 2)}) ${digits.slice(2, 7)}-${digits.slice(7)}`;
        };

        field.value = formatPhone(field.value);
        field.addEventListener('input', () => {
            const cursorAtEnd = field.selectionStart === field.value.length;
            field.value = formatPhone(field.value);
            if (cursorAtEnd) field.setSelectionRange(field.value.length, field.value.length);
        });
    });

    const instructor = document.querySelector('[name="instrutor_id"]');
    const date = document.querySelector('[name="data"]');
    const start = document.querySelector('[name="horario_inicio"]');

    if (!instructor || !date || !start) return;

    const checkAvailability = async () => {
        if (!instructor.value || !date.value || !start.value) return;

        const params = new URLSearchParams({
            instrutor_id: instructor.value,
            data: date.value,
            horario_inicio: start.value
        });

        try {
            const response = await fetch(`{{ route('agendamentos.disponibilidade') }}?${params.toString()}`, {
                headers: {'Accept': 'application/json'}
            });

            if (!response.ok) return;

            const result = await response.json();
            const message = document.querySelector('#availability-message');

            if (message) {
                message.textContent = result.available
                    ? 'Horário disponível para verificação.'
                    : 'Atenção: horário indisponível ou com conflito.';

                message.className = result.available ? 'form-help' : 'error-text';
            }
        } catch (error) {
            console.error('Falha ao consultar disponibilidade:', error);
        }
    };

    [instructor, date, start].forEach(field => {
        field.addEventListener('change', checkAvailability);
    });
});
</script>

@stack('scripts')
</body>
</html>
