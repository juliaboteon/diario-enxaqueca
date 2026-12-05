<?php
$pagina_atual_nav = basename($_SERVER['PHP_SELF']);
$primeiro_nome = htmlspecialchars(explode(' ', $usuario_nome_logado ?? 'Usuário')[0]);
?>

<meta name="csrf-token" content="<?php echo htmlspecialchars($csrf_token ?? ''); ?>">
<script src="webmcp.js" defer></script>

<header class="cabecalho">
    <a class="marca" href="index.php">
        <img src="logo-cerebro.png" alt="Logo Cérebro" class="marca-imagem">
        <span>
            <strong>Diário de enxaqueca</strong>
            <small>Registro pessoal</small>
        </span>
    </a>

    <nav class="menu-principal" aria-label="Navegação principal">
        <a href="index.php"
           class="botao-menu nav-item-destaque <?php echo $pagina_atual_nav === 'index.php' ? 'ativo' : ''; ?>">
            <span class="nav-icone" aria-hidden="true">➕</span>
            <span class="nav-texto">Novo registro</span>
        </a>
        <a href="historico.php"
           class="botao-menu <?php echo $pagina_atual_nav === 'historico.php' ? 'ativo' : ''; ?>">
            <span class="nav-icone" aria-hidden="true">📊</span>
            <span class="nav-texto">Histórico</span>
        </a>
        <a href="graficos.php"
           class="botao-menu <?php echo $pagina_atual_nav === 'graficos.php' ? 'ativo' : ''; ?>">
            <span class="nav-icone" aria-hidden="true">📈</span>
            <span class="nav-texto">Gráficos</span>
        </a>
        <a href="entenda.php"
           class="botao-menu <?php echo $pagina_atual_nav === 'entenda.php' ? 'ativo' : ''; ?>">
            <span class="nav-icone" aria-hidden="true">💡</span>
            <span class="nav-texto">Guia</span>
        </a>
    </nav>

    <!-- Controles visíveis apenas no Desktop -->
    <div class="cabecalho-direita">
        <a href="relatorio.php" class="botao-menu">📄 Relatório PDF</a>
        <button type="button" class="botao-tema" onclick="alternarTema()" title="Alternar tema">
            <span class="tema-claro">☼</span>
            <span class="tema-escuro">⏾</span>
        </button>
        <span class="usuario-logado">Olá, <?php echo $primeiro_nome; ?></span>
        <a href="logout.php" class="btn-sair">Sair</a>
    </div>

    <!-- Botão Hambúrguer visível apenas no Mobile (<= 768px) -->
    <button type="button"
            id="btnMenuMobile"
            class="btn-menu-hamburguer"
            aria-label="Abrir menu"
            aria-expanded="false"
            aria-controls="drawerMenuMobile">☰</button>
</header>

<!-- Fundo escuro e Menu Gaveta (☰) para Mobile -->
<div id="backdropMenuMobile" class="drawer-backdrop" hidden></div>

<aside id="drawerMenuMobile" class="drawer-mobile" aria-label="Menu de opções" hidden>
    <div class="drawer-topo">
        <span class="drawer-saudacao">Olá, <strong><?php echo $primeiro_nome; ?></strong></span>
        <button type="button" id="btnFecharMenuMobile" class="btn-fechar-drawer" aria-label="Fechar menu">✕</button>
    </div>

    <div class="drawer-corpo">
        <button type="button" class="drawer-item" onclick="alternarTema()">
            <span>🌓 Alternar tema (Claro / Escuro)</span>
        </button>

        <a href="entenda.php" class="drawer-item">
            <span>💡 Entenda a enxaqueca (Guia)</span>
        </a>

        <a href="relatorio.php" class="drawer-item">
            <span>📄 Exportar Relatório PDF</span>
        </a>

        <details class="drawer-privacidade">
            <summary>🔒 Privacidade e como funciona</summary>
            <p>Seus registros são vinculados exclusivamente à sua conta e protegidos por sessão segura. Use o diário para acompanhar intensidade, gatilhos e medicamentos antes das consultas médicas.</p>
        </details>
    </div>

    <div class="drawer-rodape">
        <a href="logout.php" class="drawer-btn-sair">Sair da conta</a>
    </div>
</aside>