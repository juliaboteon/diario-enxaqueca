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
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    $agora = time();
    $bloqueado_ate = $_SESSION['login_bloqueado_ate'] ?? 0;

    if ($bloqueado_ate > 0 && $agora >= $bloqueado_ate) {
        unset($_SESSION['login_tentativas'], $_SESSION['login_bloqueado_ate']);
        $bloqueado_ate = 0;
    }

    if ($agora < $bloqueado_ate) {
        $minutos_restantes = (int) ceil(($bloqueado_ate - $agora) / 60);
        $erro = "Muitas tentativas incorretas. Aguarde {$minutos_restantes} minuto(s) para tentar novamente.";
    } elseif ($email === '' || $senha === '') {
        $erro = 'Informe seu e-mail e sua senha.';
    } else {
        $stmt = $pdo->prepare('SELECT id, nome, senha_hash FROM usuarios WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($senha, $usuario['senha_hash'])) {
            unset($_SESSION['login_tentativas'], $_SESSION['login_bloqueado_ate']);
            session_regenerate_id(true);
            $_SESSION['usuario_id'] = (int) $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

            header('Location: index.php');
            exit;
        } else {
            $tentativas = ($_SESSION['login_tentativas'] ?? 0) + 1;
            $_SESSION['login_tentativas'] = $tentativas;

            if ($tentativas >= 5) {
                $_SESSION['login_bloqueado_ate'] = $agora + 300;
                $erro = 'Muitas tentativas incorretas. Acesso bloqueado por 5 minutos.';
            } else {
                $restantes = 5 - $tentativas;
                $erro = "E-mail ou senha incorretos. Você tem mais {$restantes} tentativa(s).";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar — Diário de Enxaqueca</title>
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
                <h2>Entrar no diário</h2>
            </div>

            <?php if ($erro !== ''): ?>
                <p class="auth-erro"><?php echo htmlspecialchars($erro); ?></p>
            <?php endif; ?>

            <form method="POST" class="auth-form">
                <div class="campo-full">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" required
                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                        placeholder="seuemail@exemplo.com">
                </div>

                <div class="campo-full">
                    <label for="senha">Senha</label>
                    <div class="campo-senha-wrapper">
                        <input type="password" id="senha" name="senha" required placeholder="••••••••">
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
                </div>

                <button type="submit" class="btn-salvar campo-full">Entrar</button>
            </form>

            <p class="auth-rodape">
                Ainda não tem conta? <a href="cadastro.php">Criar conta gratuita</a>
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
    </script>
    <script src="./script.js?v=2"></script>
</body>

</html>