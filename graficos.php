<?php
date_default_timezone_set('America/Sao_Paulo');
require 'auth.php';
require 'db.php';

// Período selecionado no topo (padrão: 30 dias)
$periodos_validos = [
    7 => '7 dias',
    30 => '30 dias',
    90 => '3 meses'
];
$periodo = isset($_GET['periodo']) && array_key_exists((int) $_GET['periodo'], $periodos_validos)
    ? (int) $_GET['periodo']
    : 30;

$hoje = new DateTime('today');
$inicio = (clone $hoje)->modify('-' . ($periodo - 1) . ' days');

$sql = "SELECT data_hora, intensidade, gatilhos
        FROM crises
        WHERE usuario_id = :usuario_id AND data_hora >= :inicio AND data_hora <= :fim
        ORDER BY data_hora ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    'usuario_id' => $usuario_id_logado,
    'inicio' => $inicio->format('Y-m-d 00:00:00'),
    'fim' => $hoje->format('Y-m-d 23:59:59')
]);
$crises = $stmt->fetchAll(PDO::FETCH_ASSOC);

// --- 1. MÉTRICAS PRINCIPAIS (KPIs) E AGRUPAMENTOS ---
$total_crises = count($crises);
$soma_intensidade = 0;
$dias_unicos = [];
$contagem_gatilhos = [];
$intensidade_por_gatilho = [];
$contagem_semana = [0 => 0, 1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0, 6 => 0];

$periodos_dia = [
    'Madrugada' => ['qtd' => 0, 'soma_dor' => 0],
    'Manhã' => ['qtd' => 0, 'soma_dor' => 0],
    'Tarde' => ['qtd' => 0, 'soma_dor' => 0],
    'Noite' => ['qtd' => 0, 'soma_dor' => 0],
];

foreach ($crises as $c) {
    $ts = strtotime($c['data_hora']);
    $dia_iso = date('Y-m-d', $ts);
    $dia_semana = (int) date('w', $ts);
    $hora = (int) date('G', $ts);
    $dor = (int) $c['intensidade'];

    $soma_intensidade += $dor;
    $dias_unicos[$dia_iso] = true;
    $contagem_semana[$dia_semana]++;

    // Classificação automática pelo horário já registrado
    if ($hora >= 0 && $hora <= 5) {
        $faixa = 'Madrugada';
    } elseif ($hora >= 6 && $hora <= 11) {
        $faixa = 'Manhã';
    } elseif ($hora >= 12 && $hora <= 17) {
        $faixa = 'Tarde';
    } else {
        $faixa = 'Noite';
    }
    $periodos_dia[$faixa]['qtd']++;
    $periodos_dia[$faixa]['soma_dor'] += $dor;

    if (!empty($c['gatilhos'])) {
        $lista = array_filter(array_map('trim', explode(',', $c['gatilhos'])));
        foreach ($lista as $g) {
            $g = preg_replace('/\s*\/\s*/', ' / ', $g);
            if (!isset($contagem_gatilhos[$g])) {
                $contagem_gatilhos[$g] = 0;
                $intensidade_por_gatilho[$g] = ['soma' => 0, 'qtd' => 0];
            }
            $contagem_gatilhos[$g]++;
            $intensidade_por_gatilho[$g]['soma'] += $dor;
            $intensidade_por_gatilho[$g]['qtd']++;
        }
    }
}

$dias_com_crise = count($dias_unicos);
$intensidade_media = $total_crises > 0 ? ($soma_intensidade / $total_crises) : 0;

// --- 2. CRISES POR PERÍODO DO DIA ---
$labels_periodo_dia = array_keys($periodos_dia);
$valores_periodo_dia = [];
$percentuais_periodo_dia = [];
$medias_periodo_dia = [];

foreach ($periodos_dia as $dados_p) {
    $qtd = $dados_p['qtd'];
    $valores_periodo_dia[] = $qtd;
    $percentuais_periodo_dia[] = $total_crises > 0 ? (int) round(($qtd / $total_crises) * 100) : 0;
    $medias_periodo_dia[] = $qtd > 0 ? round($dados_p['soma_dor'] / $qtd, 1) : null;
}

// --- 3. GATILHOS MAIS FREQUENTES (ORDENADOS) ---
arsort($contagem_gatilhos);
$labels_gatilhos_freq = array_keys($contagem_gatilhos);
$valores_gatilhos_freq = array_values($contagem_gatilhos);

// --- 4. GATILHO × INTENSIDADE MÉDIA (ORDENADOS) ---
$medias_gatilhos = [];
foreach ($intensidade_por_gatilho as $nome => $dados) {
    $medias_gatilhos[$nome] = round($dados['soma'] / $dados['qtd'], 1);
}
arsort($medias_gatilhos);
$labels_gatilhos_dor = array_keys($medias_gatilhos);
$valores_gatilhos_dor = array_values($medias_gatilhos);

// --- 5. CRISES POR DIA DA SEMANA ---
$labels_semana = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
$valores_semana = array_values($contagem_semana);
?>
<!DOCTYPE html>
<html lang="pt-br" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Análise Clínica — Diário de Enxaqueca</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="logo-cerebro.png">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <?php require 'navbar.php'; ?>

    <section class="abertura">
        <p class="abertura-indice">Visão para consulta</p>
        <div class="abertura-texto">
            <h1>Padrões e evolução</h1>
            <p>Acompanhe a frequência, a intensidade da dor e os gatilhos com maior impacto no período selecionado.</p>
        </div>
        <div class="abertura-grafico" aria-hidden="true">
            <span></span><span></span><span></span><span></span><span></span>
        </div>
    </section>

    <main class="dashboard analise-container">

        <div class="analise-topo">
            <div class="analise-titulo-grupo">
                <span class="analise-numero">03</span>
                <h2>Resumo clínico</h2>
            </div>

            <div class="seletor-periodo" role="group" aria-label="Selecionar período">
                <?php foreach ($periodos_validos as $dias => $rotulo): ?>
                    <a href="?periodo=<?php echo $dias; ?>"
                        class="periodo-pill <?php echo ($periodo === $dias) ? 'ativo' : ''; ?>">
                        <?php echo $rotulo; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <p class="atalho-guia" style="margin: -12px 0 0;">
            Dúvida sobre termos como aura, fotofobia ou sinais de alerta?
            <a href="entenda.php#glossario">Consultar guia da enxaqueca →</a>
        </p>

        <section class="analise-kpis">
            <article class="analise-card kpi-bloco">
                <span class="kpi-rotulo">Dias com crise</span>
                <strong class="kpi-numero">
                    <?php echo $dias_com_crise; ?> <small>de <?php echo $periodo; ?></small>
                </strong>
                <span class="kpi-legenda">Dias distintos com pelo menos 1 episódio</span>
            </article>

            <article class="analise-card kpi-bloco">
                <span class="kpi-rotulo">Intensidade média</span>
                <strong class="kpi-numero kpi-cor-dor">
                    <?php echo $total_crises > 0 ? number_format($intensidade_media, 1, ',', '.') : '—'; ?>
                    <?php if ($total_crises > 0): ?><small>/ 10</small><?php endif; ?>
                </strong>
                <span class="kpi-legenda">Média de dor entre os episódios registrados</span>
            </article>

            <article class="analise-card kpi-bloco">
                <span class="kpi-rotulo">Crises no período</span>
                <strong class="kpi-numero kpi-cor-gatilho"><?php echo $total_crises; ?></strong>
                <span class="kpi-legenda">Total de registros nos últimos <?php echo $periodo; ?> dias</span>
            </article>
        </section>

        <?php if ($total_crises > 0): ?>
            <section class="analise-grid">
                <!-- 1. Crises por período do dia -->
                <article class="analise-card">
                    <div class="grafico-cabecalho">
                        <h3>Em que período do dia as crises acontecem?</h3>
                        <p>Quantidade por turno (00h–05h59, 06h–11h59, 12h–17h59, 18h–23h59) e intensidade média</p>
                    </div>
                    <div class="canvas-wrapper">
                        <canvas id="graficoPeriodoDia"></canvas>
                    </div>
                </article>

                <!-- 2. Gatilhos mais frequentes -->
                <article class="analise-card">
                    <div class="grafico-cabecalho">
                        <h3>Quais gatilhos mais aparecem?</h3>
                        <p>Número de crises associadas a cada gatilho (1º em destaque)</p>
                    </div>
                    <div class="canvas-wrapper">
                        <?php if (count($labels_gatilhos_freq) > 0): ?>
                            <canvas id="graficoGatilhosFreq"></canvas>
                        <?php else: ?>
                            <p class="grafico-sem-dados">Nenhum gatilho informado neste período.</p>
                        <?php endif; ?>
                    </div>
                </article>

                <!-- 3. Gatilho × Intensidade -->
                <article class="analise-card">
                    <div class="grafico-cabecalho">
                        <h3>Quais gatilhos causam dor mais forte?</h3>
                        <p>Intensidade média (0 a 10) quando o gatilho está presente</p>
                    </div>
                    <div class="canvas-wrapper">
                        <?php if (count($labels_gatilhos_dor) > 0): ?>
                            <canvas id="graficoGatilhoIntensidade"></canvas>
                        <?php else: ?>
                            <p class="grafico-sem-dados">Nenhum gatilho informado neste período.</p>
                        <?php endif; ?>
                    </div>
                </article>

                <!-- 4. Crises por dia da semana -->
                <article class="analise-card">
                    <div class="grafico-cabecalho">
                        <h3>Em quais dias da semana as crises mais acontecem?</h3>
                        <p>Total de episódios distribuídos por dia da semana</p>
                    </div>
                    <div class="canvas-wrapper">
                        <canvas id="graficoDiaSemana"></canvas>
                    </div>
                </article>

            </section>
        <?php else: ?>
            <div class="analise-card estado-vazio">
                <p>Nenhuma crise registrada nos últimos <?php echo $periodo; ?> dias.</p>
                <small style="color: var(--texto-suave); display: block; margin-top: 8px;">
                    Experimente selecionar <strong>30 dias</strong> ou <strong>3 meses</strong> acima.
                </small>
            </div>
        <?php endif; ?>

    </main>

    <script>
        const dadosGraficos = {
            periodoLabels: <?php echo json_encode($labels_periodo_dia); ?>,
            periodoValores: <?php echo json_encode($valores_periodo_dia); ?>,
            periodoPercentuais: <?php echo json_encode($percentuais_periodo_dia); ?>,
            periodoMedias: <?php echo json_encode($medias_periodo_dia); ?>,
            gatilhosFreqLabels: <?php echo json_encode($labels_gatilhos_freq); ?>,
            gatilhosFreqValores: <?php echo json_encode($valores_gatilhos_freq); ?>,
            gatilhosDorLabels: <?php echo json_encode($labels_gatilhos_dor); ?>,
            gatilhosDorValores: <?php echo json_encode($valores_gatilhos_dor); ?>,
            semanaLabels: <?php echo json_encode($labels_semana); ?>,
            semanaValores: <?php echo json_encode($valores_semana); ?>
        };

        const pluginValorLateral = {
            id: 'valorLateral',
            afterDatasetsDraw(chart, args, options) {
                if (!options.ativo) return;
                const { ctx } = chart;
                const meta = chart.getDatasetMeta(0);
                ctx.save();
                ctx.textBaseline = 'middle';

                meta.data.forEach((barra, i) => {
                    const valor = chart.data.datasets[0].data[i];
                    if (valor === null || valor === undefined) return;

                    if (options.modoPeriodo) {
                        const pct = options.percentuais[i] ?? 0;
                        const media = options.medias[i];

                        if (valor > 0 && media !== null) {
                            ctx.font = '600 12px "DM Sans", sans-serif';
                            ctx.fillStyle = options.corTexto;
                            ctx.fillText(`${valor} (${pct}%)`, barra.x + 8, barra.y - 6);

                            ctx.font = '500 11px "DM Sans", sans-serif';
                            ctx.fillStyle = options.corSuave;
                            ctx.fillText(`Média dor: ${Number(media).toFixed(1).replace('.', ',')}`, barra.x + 8, barra.y + 8);
                        } else {
                            ctx.font = '500 11.5px "DM Sans", sans-serif';
                            ctx.fillStyle = options.corSuave;
                            ctx.fillText('0 (0%)', barra.x + 8, barra.y);
                        }
                        return;
                    }

                    ctx.font = '600 12px "DM Sans", sans-serif';
                    ctx.fillStyle = options.corTexto;
                    const texto = options.decimal
                        ? Number(valor).toFixed(1).replace('.', ',')
                        : String(valor);
                    ctx.fillText(texto, barra.x + 8, barra.y);
                });

                ctx.restore();
            }
        };

        Chart.register(pluginValorLateral);

        let instancias = [];

        function renderizarGraficos() {
            instancias.forEach(c => c.destroy());
            instancias = [];

            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            const corTexto = isDark ? '#f2ece5' : '#2b241f';
            const corSuave = isDark ? '#aaa09a' : '#443733';
            const corGrade = isDark ? 'rgba(255, 255, 255, 0.06)' : 'rgba(68, 55, 51, 0.12)';

            const COR_DOR = isDark ? '#f07a5e' : '#d94e30';
            const COR_DOR_SUAVE = isDark ? 'rgba(240, 122, 94, 0.35)' : 'rgba(227, 93, 63, 0.35)';
            const COR_GATILHO = isDark ? '#df7190' : '#b53858';
            const COR_GATILHO_SUAVE = isDark ? 'rgba(223, 113, 144, 0.26)' : 'rgba(196, 71, 104, 0.24)';

            // 1. Em que período do dia as crises acontecem?
            const ctxPeriodo = document.getElementById('graficoPeriodoDia');
            if (ctxPeriodo) {
                const maxPeriodo = Math.max(...dadosGraficos.periodoValores);
                const coresPeriodo = dadosGraficos.periodoValores.map(v =>
                    (v > 0 && v === maxPeriodo) ? COR_GATILHO : COR_GATILHO_SUAVE
                );

                instancias.push(new Chart(ctxPeriodo, {
                    type: 'bar',
                    data: {
                        labels: dadosGraficos.periodoLabels,
                        datasets: [{
                            data: dadosGraficos.periodoValores,
                            backgroundColor: coresPeriodo,
                            borderRadius: 6,
                            barThickness: 26
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        layout: { padding: { right: 92 } },
                        scales: {
                            x: {
                                beginAtZero: true,
                                ticks: { stepSize: 1, color: corSuave },
                                grid: { color: corGrade }
                            },
                            y: {
                                ticks: { color: corTexto, font: { size: 12.5, weight: '500' } },
                                grid: { display: false }
                            }
                        },
                        plugins: {
                            legend: { display: false },
                            valorLateral: {
                                ativo: true,
                                modoPeriodo: true,
                                corTexto: corTexto,
                                corSuave: corSuave,
                                percentuais: dadosGraficos.periodoPercentuais,
                                medias: dadosGraficos.periodoMedias
                            },
                            tooltip: {
                                callbacks: {
                                    label: (ctx) => {
                                        const i = ctx.dataIndex;
                                        const qtd = ctx.parsed.x;
                                        const pct = dadosGraficos.periodoPercentuais[i];
                                        const media = dadosGraficos.periodoMedias[i];
                                        const txtMedia = media !== null ? ` • Média dor: ${String(media).replace('.', ',')}/10` : '';
                                        return ` ${qtd} crise(s) (${pct}%)${txtMedia}`;
                                    }
                                }
                            }
                        }
                    }
                }));
            }

            // 2. Quais gatilhos mais aparecem?
            const ctxFreq = document.getElementById('graficoGatilhosFreq');
            if (ctxFreq && dadosGraficos.gatilhosFreqLabels.length > 0) {
                const coresBarras = dadosGraficos.gatilhosFreqValores.map((_, idx) =>
                    idx === 0 ? COR_GATILHO : COR_GATILHO_SUAVE
                );

                instancias.push(new Chart(ctxFreq, {
                    type: 'bar',
                    data: {
                        labels: dadosGraficos.gatilhosFreqLabels,
                        datasets: [{
                            data: dadosGraficos.gatilhosFreqValores,
                            backgroundColor: coresBarras,
                            borderRadius: 6,
                            barThickness: 18
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        layout: { padding: { right: 34 } },
                        scales: {
                            x: {
                                beginAtZero: true,
                                ticks: { stepSize: 1, color: corSuave },
                                grid: { color: corGrade }
                            },
                            y: {
                                ticks: { color: corTexto, font: { size: 12, weight: '500' } },
                                grid: { display: false }
                            }
                        },
                        plugins: {
                            legend: { display: false },
                            valorLateral: { ativo: true, corTexto: corTexto, decimal: false },
                            tooltip: {
                                callbacks: {
                                    label: (ctx) => ` ${ctx.parsed.x} crise(s)`
                                }
                            }
                        }
                    }
                }));
            }

            // 3. Quais gatilhos causam dor mais forte?
            const ctxDorGatilho = document.getElementById('graficoGatilhoIntensidade');
            if (ctxDorGatilho && dadosGraficos.gatilhosDorLabels.length > 0) {
                const coresIntensidade = dadosGraficos.gatilhosDorValores.map((_, idx) =>
                    idx === 0 ? COR_DOR : COR_DOR_SUAVE
                );

                instancias.push(new Chart(ctxDorGatilho, {
                    type: 'bar',
                    data: {
                        labels: dadosGraficos.gatilhosDorLabels,
                        datasets: [{
                            data: dadosGraficos.gatilhosDorValores,
                            backgroundColor: coresIntensidade,
                            borderRadius: 6,
                            barThickness: 18
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        layout: { padding: { right: 40 } },
                        scales: {
                            x: {
                                min: 0,
                                max: 10,
                                ticks: { stepSize: 2, color: corSuave },
                                grid: { color: corGrade }
                            },
                            y: {
                                ticks: { color: corTexto, font: { size: 12, weight: '500' } },
                                grid: { display: false }
                            }
                        },
                        plugins: {
                            legend: { display: false },
                            valorLateral: { ativo: true, corTexto: corTexto, decimal: true },
                            tooltip: {
                                callbacks: {
                                    label: (ctx) => ` Média: ${Number(ctx.parsed.x).toFixed(1).replace('.', ',')} / 10`
                                }
                            }
                        }
                    }
                }));
            }

            // 4. Em quais dias da semana as crises mais acontecem?
            const ctxSemana = document.getElementById('graficoDiaSemana');
            if (ctxSemana) {
                const maxSemana = Math.max(...dadosGraficos.semanaValores);
                const coresSemana = dadosGraficos.semanaValores.map(v =>
                    (v > 0 && v === maxSemana) ? COR_GATILHO : COR_GATILHO_SUAVE
                );

                instancias.push(new Chart(ctxSemana, {
                    type: 'bar',
                    data: {
                        labels: dadosGraficos.semanaLabels,
                        datasets: [{
                            data: dadosGraficos.semanaValores,
                            backgroundColor: coresSemana,
                            borderRadius: 6,
                            barThickness: 26
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            x: {
                                ticks: { color: corTexto, font: { weight: '500' } },
                                grid: { display: false }
                            },
                            y: {
                                beginAtZero: true,
                                grace: 1,
                                ticks: { stepSize: 1, color: corSuave },
                                grid: { color: corGrade }
                            }
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: (ctx) => ` ${ctx.parsed.y} crise(s)`
                                }
                            }
                        }
                    }
                }));
            }
        }

        renderizarGraficos();

        const observadorTema = new MutationObserver(() => {
            renderizarGraficos();
        });

        observadorTema.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ['data-theme']
        });
    </script>
    <script src="./script.js"></script>
</body>

</html>