<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema</title>
    <style>
        * {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            background-color: #000000;
            color: white;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-image: linear-gradient(135deg, #080011 0%, #1a0033 50%, #000000 100%);
        }

        .login-container {
            background-color: #000000;
            border: 1px solid #8257E6;
            border-radius: 10px;
            padding: 40px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 10px 30px rgba(130, 87, 230, 0.2);
            backdrop-filter: blur(10px);
            animation: slideIn 0.8s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .login-header h1 {
            color: #8257E6;
            font-size: 2.5em;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .login-header p {
            color: rgb(165, 165, 165);
            font-size: 14px;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 6px;
            font-size: 14px;
        }

        .alert-danger {
            background-color: rgba(245, 48, 3, 0.1);
            border: 1px solid #F53003;
            color: #ff6b6b;
        }

        .alert-success {
            background-color: rgba(130, 87, 230, 0.1);
            border: 1px solid #8257E6;
            color: #8257E6;
        }

        .alert ul {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .alert li {
            margin-bottom: 5px;
        }

        .alert li:last-child {
            margin-bottom: 0;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            color: #fff;
            font-size: 16px;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            font-size: 16px;
            border: 1px solid #8257E6;
            border-radius: 6px;
            background-color: #0f0f0f;
            color: white;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: #6442b4;
            background-color: #1a1a1a;
            box-shadow: 0 0 0 3px rgba(130, 87, 230, 0.1);
        }

        .form-group input::placeholder {
            color: rgb(165, 165, 165);
        }

        .login-button {
            width: 100%;
            padding: 15px;
            font-size: 16px;
            font-weight: 600;
            color: white;
            background-color: #8257E6;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .login-button:hover {
            background-color: #6442b4;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(130, 87, 230, 0.3);
        }

        .login-button:active {
            background-color: #53309a;
            transform: translateY(0);
        }

        .login-footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid rgba(130, 87, 230, 0.2);
        }

        .login-footer a {
            color: #8257E6;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s ease;
        }

        .login-footer a:hover {
            color: #897fa1;
        }

        /* Responsividade */
        @media (max-width: 768px) {
            .login-container {
                margin: 20px;
                padding: 30px 25px;
            }

            .login-header h1 {
                font-size: 2em;
            }

            .form-group input {
                padding: 10px 12px;
                font-size: 14px;
            }

            .login-button {
                padding: 12px;
                font-size: 14px;
            }
        }

        @media (max-width: 480px) {
            .login-container {
                margin: 15px;
                padding: 25px 20px;
            }

            .login-header h1 {
                font-size: 1.8em;
            }
        }

        /* Animação de loading para o botão */
        .login-button.loading {
            position: relative;
            color: transparent;
        }

        .login-button.loading:after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            top: 50%;
            left: 50%;
            margin-left: -10px;
            margin-top: -10px;
            border: 2px solid transparent;
            border-top-color: #ffffff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }

        /* Efeito de partículas no fundo */
        .background-particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }

        .particle {
            position: absolute;
            width: 2px;
            height: 2px;
            background-color: #8257E6;
            border-radius: 50%;
            opacity: 0.3;
            animation: float 6s infinite ease-in-out;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px) translateX(0px);
                opacity: 0.3;
            }
            50% {
                transform: translateY(-20px) translateX(10px);
                opacity: 0.6;
            }
        }
    </style>
</head>
<body>
    <!-- Partículas decorativas -->
    <div class="background-particles">
        <div class="particle" style="left: 10%; top: 20%; animation-delay: 0s;"></div>
        <div class="particle" style="left: 20%; top: 80%; animation-delay: 1s;"></div>
        <div class="particle" style="left: 80%; top: 10%; animation-delay: 2s;"></div>
        <div class="particle" style="left: 70%; top: 60%; animation-delay: 3s;"></div>
        <div class="particle" style="left: 30%; top: 40%; animation-delay: 4s;"></div>
        <div class="particle" style="left: 90%; top: 70%; animation-delay: 5s;"></div>
    </div>

    <div class="login-container">
        <div class="login-header">
            <h1>Entrar</h1>
            <p>Acesse sua conta para continuar</p>
        </div>

        <!-- Exemplo de alerta de erro -->
        <div class="alert alert-danger" style="display: none;">
            <ul>
                <li>Email é obrigatório</li>
                <li>Senha deve ter pelo menos 6 caracteres</li>
            </ul>
        </div>

        <!-- Exemplo de alerta de sucesso -->
        <div class="alert alert-success" style="display: none;">
            Login realizado com sucesso!
        </div>

        <form method="POST" action="{{ route('login')}}">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Digite seu email" required>
            </div>

            <div class="form-group">
                <label for="password">Senha</label>
                <input type="password" id="password" name="password" placeholder="Digite sua senha" required>
            </div>

            <button type="submit" class="login-button">
                Entrar
            </button>
        </form>
    </div>

    <script>
        // Adiciona efeito de loading no botão ao submeter
        document.querySelector('form').addEventListener('submit', function(e) {
            const button = document.querySelector('.login-button');
            button.classList.add('loading');
            button.disabled = true;
        });


    </script>
</body>
</html>