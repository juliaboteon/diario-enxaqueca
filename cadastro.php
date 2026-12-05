<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
    session_start();
}
require 'db.php';

if (isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirma = $_POST['confirma_senha'] ?? '';

    if ($nome === '' || $email === '' || $senha === '') {
        $erro = 'Preencha todos os campos obrigatórios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Informe um e-mail válido.';
    } elseif (
        strlen($senha) < 8 ||
        !preg_match('/[A-Z]/', $senha) ||
        !preg_match('/[a-z]/', $senha) ||
        !preg_match('/[0-9]/', $senha) ||
        !preg_match('/[\W_]/', $senha)
    ) {
        $erro = 'A senha deve ter pelo menos 8 caracteres, incluindo letra maiúscula, minúscula, número e símbolo.';
    } elseif ($senha !== $confirma) {
        $erro = 'As senhas não coincidem.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);

        if ($stmt->fetch()) {
            $erro = 'Este e-mail já está cadastrado.';
        } else {
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $ins = $pdo->prepare('INSERT INTO usuarios (nome, email, senha_hash) VALUES (:nome, :email, :hash)');
            $ins->execute([
                'nome' => $nome,
                'email' => $email,
                'hash' => $hash
            ]);

            session_regenerate_id(true);
            $_SESSION['usuario_id'] = (int) $pdo->lastInsertId();
            $_SESSION['usuario_nome'] = $nome;

            header('Location: index.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Conta — Diário de Enxaqueca</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="logo-cerebro.png">
</head>

<body>
    <header class="cabecalho">
        <a class="marca" href="login.php">
            <img src="logo-cerebro.png" alt="Logo Cérebro" class="marca-imagem">
            <span>
                <strong>Diário de enxaqueca</strong>
                <small>Registro pessoal</small>
            </span>
        </a>

        <div class="cabecalho-direita">
            <button class="botao-tema" onclick="alternarTema()">
                <span class="tema-claro">☼</span>
                <span class="tema-escuro">⏾</span>
            </button>
        </div>
    </header>

    <main class="auth-wrapper">
        <div class="card card-registro auth-card">
            <div class="titulo-secao">
                <span>01</span>
                <h2>Criar conta</h2>
            </div>

            <?php if ($erro !== ''): ?>
                <p class="auth-erro"><?php echo htmlspecialchars($erro); ?></p>
            <?php endif; ?>

            <form method="POST" class="auth-form">
                <div class="campo-full">
                    <label for="nome">Seu nome</label>
                    <input type="text" id="nome" name="nome" required
                        value="<?php echo htmlspecialchars($_POST['nome'] ?? ''); ?>"
                        placeholder="Como gostaria de ser chamada(o)">
                </div>

                <div class="campo-full">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" required
                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                        placeholder="seuemail@exemplo.com">
                </div>

                <div class="campo-full">
                    <label for="senha">Senha (mínimo 6 caracteres)</label>
                    <div class="campo-senha-wrapper">
                        <input type="password" id="senha" name="senha" required minlength="8" placeholder="••••••••">
                        <button type="button" class="btn-ver-senha" onclick="alternarSenha('senha', this)"
                            aria-label="Mostrar senha" title="Mostrar senha">
                            <svg class="icone-olho-aberto" width="18" height="18" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                            <svg class="icone-olho-fechado" width="18" height="18" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                style="display: none;">
                                <path
                                    d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24">
                                </path>
                                <line x1="1" y1="1" x2="23" y2="23"></line>
                            </svg>
                        </button>
                    </div>
                    <ul class="requisitos-senha" id="requisitosSenha">
                        <li data-regra="tamanho">Mínimo de 8 caracteres</li>
                        <li data-regra="maiuscula">Uma letra maiúscula (A–Z)</li>
                        <li data-regra="minuscula">Uma letra minúscula (a–z)</li>
                        <li data-regra="numero">Um número (0–9)</li>
                        <li data-regra="simbolo">Um símbolo (!@#$%...)</li>
                    </ul>
                </div>

                <div class="campo-full">
                    <label for="confirma_senha">Confirmar senha</label>
                    <div class="campo-senha-wrapper">
                        <input type="password" id="confirma_senha" name="confirma_senha" required minlength="8"
                            placeholder="••••••••">
                        <button type="button" class="btn-ver-senha" onclick="alternarSenha('confirma_senha', this)"
                            aria-label="Mostrar senha" title="Mostrar senha">
                            <svg class="icone-olho-aberto" width="18" height="18" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                            <svg class="icone-olho-fechado" width="18" height="18" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                style="display: none;">
                                <path
                                    d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24">
                                </path>
                                <line x1="1" y1="1" x2="23" y2="23"></line>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-salvar campo-full">Criar meu diário</button>
            </form>

            <p class="auth-rodape">
                Já tem cadastro? <a href="login.php">Entrar na conta</a>
            </p>
        </div>
    </main>

    <script>
        function alternarSenha(inputId, botao) {
            const input = document.getElementById(inputId);
            if (!input) return;

            const aberto = botao.querySelector('.icone-olho-aberto');
            const fechado = botao.querySelector('.icone-olho-fechado');
            const mostrar = input.type === 'password';

            input.type = mostrar ? 'text' : 'password';
            if (aberto) aberto.style.display = mostrar ? 'none' : 'block';
            if (fechado) fechado.style.display = mostrar ? 'block' : 'none';
            botao.setAttribute('aria-label', mostrar ? 'Ocultar senha' : 'Mostrar senha');
            botao.setAttribute('title', mostrar ? 'Ocultar senha' : 'Mostrar senha');
        }
        const inputSenhaCadastro = document.getElementById('senha');
        const listaRequisitos = document.getElementById('requisitosSenha');

        if (inputSenhaCadastro && listaRequisitos) {
            const regras = {
                tamanho: (v) => v.length >= 8,
                maiuscula: (v) => /[A-Z]/.test(v),
                minuscula: (v) => /[a-z]/.test(v),
                numero: (v) => /[0-9]/.test(v),
                simbolo: (v) => /[\W_]/.test(v)
            };

            inputSenhaCadastro.addEventListener('input', () => {
                const valor = inputSenhaCadastro.value;
                listaRequisitos.querySelectorAll('li').forEach((item) => {
                    const ok = regras[item.dataset.regra](valor);
                    item.classList.toggle('cumprido', ok);
                });
            });
        }
    </script>
    <script src="./script.js?v=2"></script>
</body>

</html>