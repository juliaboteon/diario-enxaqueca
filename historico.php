<?php
date_default_timezone_set('America/Sao_Paulo');
require 'auth.php';
require 'db.php';

$mensagem = "";
if (isset($_GET['sucesso'])) {
    if ($_GET['sucesso'] == 1) {
        $mensagem = "<p class='sucesso'>Registro salvo com sucesso!</p>";
    } elseif ($_GET['sucesso'] == 2) {
        $mensagem = "<p class='sucesso'>Registro atualizado com sucesso!</p>";
    } elseif ($_GET['sucesso'] == 3) {
        $mensagem = "<p class='sucesso' style='background-color: rgba(244, 67, 54, 0.1); color: #f44336;'>Registro apagado com sucesso!</p>";
    }
    unset($_GET['sucesso']);
}

// --- 1. FILTROS E PAGINAÇÃO DA TABELA ---
$filtro_mes = $_GET['mes'] ?? '';
$filtro_sintoma = trim($_GET['sintoma'] ?? '');
$filtro_gatilho = trim($_GET['gatilho'] ?? '');
$pagina_atual = max(1, (int) ($_GET['pagina'] ?? 1));
$por_pagina = 10;
$offset = ($pagina_atual - 1) * $por_pagina;

$where = ["usuario_id = :usuario_id"];
$params = ['usuario_id' => $usuario_id_logado];

if ($filtro_mes !== '') {
    $where[] = "DATE_FORMAT(data_hora, '%Y-%m') = :mes";
    $params['mes'] = $filtro_mes;
}
if ($filtro_sintoma !== '') {
    $where[] = "sintomas LIKE :sintoma";
    $params['sintoma'] = "%$filtro_sintoma%";
}
if ($filtro_gatilho !== '') {
    $where[] = "gatilhos LIKE :gatilho";
    $params['gatilho'] = "%$filtro_gatilho%";
}

$sql_where = count($where) > 0 ? 'WHERE ' . implode(' AND ', $where) : '';

$stmt_total = $pdo->prepare("SELECT COUNT(*) FROM crises $sql_where");
$stmt_total->execute($params);
$total_registros = (int) $stmt_total->fetchColumn();
$total_paginas = max(1, ceil($total_registros / $por_pagina));

$sql = "SELECT * FROM crises $sql_where ORDER BY data_hora DESC LIMIT $por_pagina OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$historico_crises = $stmt->fetchAll(PDO::FETCH_ASSOC);

// --- 2. DADOS DO HEATMAP DE CALENDÁRIO ---
$cal_mes = $_GET['cal_mes'] ?? ($filtro_mes !== '' ? $filtro_mes : date('Y-m'));
if (!preg_match('/^\d{4}-\d{2}$/', $cal_mes)) {
    $cal_mes = date('Y-m');
}
$stmt_cal = $pdo->prepare("SELECT * FROM crises WHERE usuario_id = :usuario_id AND DATE_FORMAT(data_hora, '%Y-%m') = :cal_mes ORDER BY data_hora ASC");
$stmt_cal->execute([
    'usuario_id' => $usuario_id_logado,
    'cal_mes' => $cal_mes
]);

$dt_cal = DateTime::createFromFormat('Y-m-d', $cal_mes . '-01');
$mes_anterior = (clone $dt_cal)->modify('-1 month')->format('Y-m');
$mes_proximo = (clone $dt_cal)->modify('+1 month')->format('Y-m');
$total_dias_mes = (int) $dt_cal->format('t');
$primeiro_dia_semana = (int) $dt_cal->format('w'); 

$meses_pt = [
    1 => 'Janeiro',
    2 => 'Fevereiro',
    3 => 'Março',
    4 => 'Abril',
    5 => 'Maio',
    6 => 'Junho',
    7 => 'Julho',
    8 => 'Agosto',
    9 => 'Setembro',
    10 => 'Outubro',
    11 => 'Novembro',
    12 => 'Dezembro'
];
$titulo_calendario = $meses_pt[(int) $dt_cal->format('n')] . ' ' . $dt_cal->format('Y');
$crises_calendario = $stmt_cal->fetchAll(PDO::FETCH_ASSOC);

$dias_heatmap = [];
$ultimo_dia_com_crise = null;

foreach ($crises_calendario as $c) {
    $dia_num = (int) date('j', strtotime($c['data_hora']));
    $dor = (int) $c['intensidade'];
    $ultimo_dia_com_crise = $dia_num;

    if (!isset($dias_heatmap[$dia_num])) {
        $dias_heatmap[$dia_num] = [
            'data_formatada' => date('d/m/Y', strtotime($c['data_hora'])),
            'max_dor' => $dor,
            'episodios' => []
        ];
    } else {
        $dias_heatmap[$dia_num]['max_dor'] = max($dias_heatmap[$dia_num]['max_dor'], $dor);
    }

    $dias_heatmap[$dia_num]['episodios'][] = [
        'hora' => date('H:i', strtotime($c['data_hora'])),
        'intensidade' => $dor,
        'sintomas' => !empty($c['sintomas']) ? $c['sintomas'] : 'Nenhum registrado',
        'gatilhos' => !empty($c['gatilhos']) ? $c['gatilhos'] : 'Nenhum registrado',
        'medicamento' => !empty($c['medicamento']) ? $c['medicamento'] : 'Nenhum registrado'
    ];
}

$query_anterior = array_merge($_GET, ['cal_mes' => $mes_anterior]);
$query_proximo = array_merge($_GET, ['cal_mes' => $mes_proximo]);
?>
<!DOCTYPE html>
<html lang="pt-br" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diário de Enxaqueca</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="logo-cerebro.png">
</head>

<body>
    <?php require 'navbar.php'; ?>

    <section class="abertura">
        <p class="abertura-indice">Cuide do seu bem-estar</p>
        <div class="abertura-texto">
            <h1>Como foi a crise de hoje?</h1>
            <p>Registre os detalhes enquanto ainda estão frescos. Depois, fica mais fácil observar o que se repete.</p>
        </div>
        <div class="abertura-grafico" aria-hidden="true">
            <span></span><span></span><span></span><span></span><span></span>
        </div>
    </section>

    <main class="dashboard">
        <section class="painel-direito">
            <div class="card card-historico">
                <?php echo $mensagem; ?>

                <div class="titulo-secao">
                    <span>02</span>
                    <h2>Histórico</h2>
                    <small><?php echo $total_registros; ?> registros</small>
                </div>
                <p class="atalho-guia">
                    Dúvida sobre termos como aura, fotofobia ou sinais de alerta?
                    <a href="entenda.php#glossario">Consultar guia da enxaqueca →</a>
                </p>

                <div class="heatmap-wrapper" id="heatmap-calendario">
                    <div class="heatmap-box">
                        <div class="heatmap-header">
                            <a href="?<?php echo http_build_query($query_anterior); ?>#heatmap-calendario"
                                class="heatmap-nav" aria-label="Mês anterior">‹</a>
                            <strong><?php echo $titulo_calendario; ?></strong>
                            <a href="?<?php echo http_build_query($query_proximo); ?>#heatmap-calendario"
                                class="heatmap-nav" aria-label="Próximo mês">›</a>
                        </div>

                        <div class="heatmap-dias-semana">
                            <span>Dom</span><span>Seg</span><span>Ter</span><span>Qua</span><span>Qui</span><span>Sex</span><span>Sáb</span>
                        </div>

                        <div class="heatmap-grade">
                            <?php for ($v = 0; $v < $primeiro_dia_semana; $v++): ?>
                                <div class="heatmap-dia vazio"></div>
                            <?php endfor; ?>

                            <?php for ($d = 1; $d <= $total_dias_mes; $d++):
                                $tem_crise = isset($dias_heatmap[$d]);
                                $nivel_classe = 'nivel-0';
                                if ($tem_crise) {
                                    $max = $dias_heatmap[$d]['max_dor'];
                                    if ($max <= 3)
                                        $nivel_classe = 'dor-leve';
                                    elseif ($max <= 7)
                                        $nivel_classe = 'dor-moderada';
                                    else
                                        $nivel_classe = 'dor-intensa';
                                }
                                $ativo_inicial = ($d === $ultimo_dia_com_crise) ? 'selecionado' : '';
                                ?>
                                <button type="button"
                                    class="heatmap-dia <?php echo $nivel_classe . ' ' . $ativo_inicial; ?>"
                                    data-dia="<?php echo $d; ?>" aria-label="Dia <?php echo $d; ?>">
                                    <?php echo $d; ?>
                                </button>
                            <?php endfor; ?>
                        </div>

                        <div class="heatmap-legenda">
                            <span>Sem crise</span>
                            <div class="legenda-escala">
                                <i class="nivel-0" title="Sem registro"></i>
                                <i class="dor-leve" title="0–3 Leve"></i>
                                <i class="dor-moderada" title="4–7 Moderada"></i>
                                <i class="dor-intensa" title="8–10 Intensa"></i>
                            </div>
                            <span>Leve • Moderada • Intensa</span>
                        </div>
                    </div>

                    <div class="heatmap-detalhes" id="heatmap-detalhes">
                        <div class="detalhes-cabecalho">
                            <span class="detalhes-tag">Resumo do dia</span>
                            <strong id="detalhes-data">—</strong>
                        </div>
                        <div id="detalhes-conteudo" class="detalhes-lista">
                            <p class="detalhes-vazio">Toque em um dia no calendário para ver os detalhes registrados.
                            </p>
                        </div>
                    </div>
                </div>

                <form method="GET" class="filtros-historico">
                    <input type="hidden" name="cal_mes" value="<?php echo htmlspecialchars($cal_mes); ?>">

                    <div class="filtro-grupo">
                        <label for="filtro-mes">Período</label>
                        <input type="<?php echo $filtro_mes !== '' ? 'month' : 'text'; ?>" id="filtro-mes" name="mes"
                            placeholder="Todos os meses" value="<?php echo htmlspecialchars($filtro_mes); ?>"
                            onfocus="this.type='month'" onblur="if(!this.value) this.type='text'">
                    </div>

                    <div class="filtro-grupo">
                        <label for="filtro-sintoma">Sintoma</label>
                        <input type="text" id="filtro-sintoma" name="sintoma" placeholder="Ex: Fotofobia, Náusea..."
                            value="<?php echo htmlspecialchars($filtro_sintoma); ?>">
                    </div>

                    <div class="filtro-grupo">
                        <label for="filtro-gatilho">Gatilho</label>
                        <input type="text" id="filtro-gatilho" name="gatilho" placeholder="Ex: Sono, Estresse..."
                            value="<?php echo htmlspecialchars($filtro_gatilho); ?>">
                    </div>

                    <div class="filtro-acoes">
                        <button type="submit" class="btn-filtrar">Filtrar</button>
                        <a href="historico.php" class="btn-limpar-filtro">Limpar filtros</a>
                    </div>
                </form>

                <!-- LEGENDA DA TABELA -->
                <div class="legenda-dor">
                    <span>Escala de dor:</span>
                    <span class="legenda-pill dor-leve">0–3 Leve</span>
                    <span class="legenda-pill dor-moderada">4–7 Moderada</span>
                    <span class="legenda-pill dor-intensa">8–10 Intensa</span>
                </div>

                <?php if (count($historico_crises) > 0): ?>
                    <div class="tabela-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Data e Hora</th>
                                    <th>Dor</th>
                                    <th>Aura</th>
                                    <th>Sintomas</th>
                                    <th>Gatilhos</th>
                                    <th>Medicamento</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($historico_crises as $crise): ?>
                                    <?php
                                    $dor = (int) $crise['intensidade'];
                                    $classe_cor = ($dor <= 3) ? 'dor-leve' : (($dor <= 7) ? 'dor-moderada' : 'dor-intensa');
                                    $lista_sintomas = array_filter(array_map('trim', explode(',', $crise['sintomas'] ?? '')));
                                    $lista_gatilhos = array_filter(array_map('trim', explode(',', $crise['gatilhos'] ?? '')));
                                    ?>
                                    <tr>
                                        <td data-label="Data e Hora" style="white-space: nowrap;">
                                            <?php echo date('d/m/Y H:i', strtotime($crise['data_hora'])); ?>
                                        </td>
                                        <td data-label="Intensidade">
                                            <span
                                                class="badge-dor <?php echo $classe_cor; ?>"><?php echo htmlspecialchars($dor); ?></span>
                                        </td>
                                        <td data-label="Aura">
                                            <?php if ($crise['teve_aura'] == 'sim'): ?>
                                                <span style="color: var(--rosa); font-weight: 600;">Sim</span>
                                                <?php if (!empty($crise['tipo_aura'])): ?>
                                                    <br><small
                                                        style="color: var(--texto-suave); font-size: 11px;"><?php echo htmlspecialchars($crise['tipo_aura']); ?></small>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span style="color: var(--texto-suave);">Não</span>
                                            <?php endif; ?>
                                        </td>
                                        <td data-label="Sintomas">
                                            <?php if (count($lista_sintomas) > 0): ?>
                                                <div class="chips-container">
                                                    <?php foreach ($lista_sintomas as $s): ?>
                                                        <span class="chip-tag"><?php echo htmlspecialchars($s); ?></span>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php else: ?>
                                                <span style="color: var(--texto-suave);">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td data-label="Gatilhos">
                                            <?php if (count($lista_gatilhos) > 0): ?>
                                                <div class="chips-container">
                                                    <?php foreach ($lista_gatilhos as $g): ?>
                                                        <span class="chip-tag chip-gatilho"><?php echo htmlspecialchars($g); ?></span>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php else: ?>
                                                <span style="color: var(--texto-suave);">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td data-label="Medicamento">
                                            <?php echo htmlspecialchars(!empty($crise['medicamento']) ? $crise['medicamento'] : '—'); ?>
                                        </td>
                                        <td data-label="Ações">
                                            <div class="acoes-grupo">
                                                <a href="editar.php?id=<?php echo $crise['id']; ?>"
                                                    class="btn-acao btn-editar">✏️ Editar</a>
                                                <form method="POST" action="apagar.php" class="form-apagar-inline"
                                                    onsubmit="return confirm('Apagar este registro?');">
                                                    <input type="hidden" name="id" value="<?php echo (int) $crise['id']; ?>">
                                                    <input type="hidden" name="csrf_token"
                                                        value="<?php echo htmlspecialchars($csrf_token); ?>">
                                                    <button type="submit" class="btn-acao btn-apagar">🗑️ Excluir</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if ($total_paginas > 1): ?>
                        <div class="paginacao">
                            <?php for ($p = 1; $p <= $total_paginas; $p++):
                                $query_params = array_merge($_GET, ['pagina' => $p]);
                                ?>
                                <a href="?<?php echo http_build_query($query_params); ?>"
                                    class="botao-menu <?php echo ($p === $pagina_atual) ? 'ativo' : ''; ?>">
                                    <?php echo $p; ?>
                                </a>
                            <?php endfor; ?>
                        </div>
                    <?php endif; ?>

                <?php else: ?>
                    <div class="estado-vazio">
                        <p>Nenhuma crise encontrada com os filtros atuais.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <script>
        const dadosHeatmap = <?php echo json_encode($dias_heatmap, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
        const mesAtualCal = "<?php echo $dt_cal->format('m/Y'); ?>";
        const diaInicial = <?php echo $ultimo_dia_com_crise ? (int) $ultimo_dia_com_crise : 'null'; ?>;

        const botoesDias = document.querySelectorAll('.heatmap-dia[data-dia]');
        const elData = document.getElementById('detalhes-data');
        const elConteudo = document.getElementById('detalhes-conteudo');

        function escaparHtml(texto) {
            const div = document.createElement('div');
            div.textContent = texto;
            return div.innerHTML;
        }

        function mostrarResumoDia(dia) {
            botoesDias.forEach(btn => btn.classList.toggle('selecionado', parseInt(btn.dataset.dia, 10) === dia));

            const diaFormatado = String(dia).padStart(2, '0') + '/' + mesAtualCal;
            const info = dadosHeatmap[dia];

            if (!info) {
                elData.textContent = diaFormatado;
                elConteudo.innerHTML = '<p class="detalhes-vazio">Sem crise registrada neste dia (Intensidade 0).</p>';
                return;
            }

            elData.textContent = `${info.data_formatada} • ${info.episodios.length} registro(s)`;
            elConteudo.innerHTML = info.episodios.map(ep => {
                const classeDor = ep.intensidade <= 3 ? 'dor-leve' : (ep.intensidade <= 7 ? 'dor-moderada' : 'dor-intensa');
                return `
                    <div class="resumo-episodio">
                        <div class="resumo-topo">
                            <span>🕒 <strong>${escaparHtml(ep.hora)}</strong></span>
                            <span class="legenda-pill ${classeDor}">Dor ${ep.intensidade}/10</span>
                        </div>
                        <p><strong>Sintomas:</strong> ${escaparHtml(ep.sintomas)}</p>
                        <p><strong>Gatilhos:</strong> ${escaparHtml(ep.gatilhos)}</p>
                        <p><strong>Medicamento:</strong> ${escaparHtml(ep.medicamento)}</p>
                    </div>
                `;
            }).join('');
        }

        botoesDias.forEach(btn => {
            btn.addEventListener('click', () => {
                mostrarResumoDia(parseInt(btn.dataset.dia, 10));
            });
        });

        if (diaInicial !== null) {
            mostrarResumoDia(diaInicial);
        }
    </script>
    <script src="./script.js"></script>
</body>

</html>