<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entrar | Corpo & Movimento Studio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="login-page">
    <main class="login-card">
        <div class="login-brand">
            <span class="brand-mark" style="width:52px;height:52px;font-size:18px">CM</span>
        </div>

        <h1 class="login-title">Corpo & Movimento</h1>
        <p class="login-subtitle">Acesse o painel de gestão do estúdio.</p>

        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label" for="email">E-mail</label>
                <input class="field" id="email" type="email" name="email"
                    value="{{ old('email') }}" autocomplete="username" required autofocus>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Senha</label>
                <input class="field" id="password" type="password" name="password"
                    autocomplete="current-password" required>
            </div>

            <button class="btn btn-primary" type="submit">Entrar no sistema</button>
        </form>
    </main>
</body>
</html>
