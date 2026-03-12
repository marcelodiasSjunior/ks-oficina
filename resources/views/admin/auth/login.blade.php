<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Admin KS Oficina</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Michroma&family=Prompt:wght@400;500;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --verde-escuro: #2E6B49;
            --branco: #FFFFFF;
            --cinza: #666666;
            --font-body: 'Prompt', sans-serif;
            --font-brand: 'Michroma', sans-serif;
        }

        body {
            font-family: var(--font-body);
            background: linear-gradient(135deg, var(--verde-escuro) 0%, #1a4d32 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        .login-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            padding: 40px;
            width: 100%;
            max-width: 400px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header h1 {
            font-family: var(--font-brand);
            color: var(--verde-escuro);
            font-size: 26px;
            letter-spacing: 0.08em;
            margin-bottom: 5px;
        }

        .login-header p {
            font-family: var(--font-body);
            font-weight: 500;
            color: var(--cinza);
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            font-family: var(--font-body);
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--verde-escuro);
        }

        .form-control {
            font-family: var(--font-body);
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--verde-escuro);
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 15px 0;
        }

        .form-check input {
            width: 18px;
            height: 18px;
        }

        .btn-login {
            font-family: var(--font-body);
            width: 100%;
            padding: 14px;
            background-color: var(--verde-escuro);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.02em;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn-login:hover {
            background-color: #1a4d32;
        }

        .alert {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-size: 14px;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            color: var(--verde-escuro);
            text-decoration: none;
            font-weight: 600;
        }

        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>KS OFICINA</h1>
            <p>Painel Administrativo</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Senha</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>

            <div class="form-check">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Lembrar-me</label>
            </div>

            <button type="submit" class="btn-login">ENTRAR</button>
        </form>

        <div class="back-link">
            <a href="{{ route('home') }}">← Voltar para o site</a>
        </div>
    </div>
</body>
</html>
