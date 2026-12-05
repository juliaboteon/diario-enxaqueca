<?php
date_default_timezone_set('America/Sao_Paulo');
require 'auth.php';
require 'db.php';

$periodos_validos = [
    30  => 'Últimos 30 dias',
    90  => 'Últimos 3 meses',
    180 => 'Últimos 6 meses',
    0   => 'Todo o histórico'
];

$periodo = isset($_GET['periodo']) && array_key_exists((int)$_GET['periodo'], $periodos_validos)
    ? (int)$_GET['periodo']
    : 30;

if ($periodo > 0) {
    $hoje = new DateTime('today');
    $inicio = (clone $hoje)->modify('-' . ($periodo - 1) . ' days');

    $sql = "SELECT * FROM crises
            WHERE usuario_id = :usuario_id AND data_hora >= :inicio AND data_hora <= :fim
            ORDER BY data_hora DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'usuario_id' => $usuario_id_logado,
        'inicio'     => $inicio->format('Y-m-d 00:00:00'),
        'fim'        => $hoje->format('Y-m-d 23:59:59')
    ]);
    $texto_periodo = $periodos_validos[$periodo] . ' (' . $inicio->format('d/m/Y') . ' a ' . $hoje->format('d/m/Y') . ')';
} else {
    $sql = "SELECT * FROM crises WHERE usuario_id = :usuario_id ORDER BY data_hora DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['usuario_id' => $usuario_id_logado]);
    $texto_periodo = 'Todo o histórico registrado';
}

$crises = $stmt->fetchAll(PDO::FETCH_ASSOC);
$total_crises = count($crises);

// Consolidação dos indicadores clínicos
$soma_intensidade = 0;
$intensidade_max = 0;
$total_com_aura = 0;
$contagem_gatilhos = [];
$contagem_medicamentos = [];

foreach ($crises as $c) {
    $intensidade = (int)$c['intensidade'];
    $soma_intensidade += $intensidade;
    if ($intensidade > $intensidade_max) {
        $intensidade_max = $intensidade;
    }

    $aura_val = strtolower(trim((string)($c['teve_aura'] ?? '')));
    if (in_array($aura_val, ['sim', '1', 'true'], true)) {
        $total_com_aura++;
    }

    if (!empty($c['gatilhos'])) {
        foreach (explode(',', $c['gatilhos']) as $g) {
            $g = trim($g);
            if ($g !== '') {
                $contagem_gatilhos[$g] = ($contagem_gatilhos[$g] ?? 0) + 1;
            }
        }
    }

    $med = trim((string)($c['medicamento'] ?? ''));
    if ($med !== '' && $med !== '-') {
        $contagem_medicamentos[$med] = ($contagem_medicamentos[$med] ?? 0) + 1;
    }
}

$media_intensidade = $total_crises > 0 ? number_format($soma_intensidade / $total_crises, 1, ',', '.') : '0,0';
$percentual_aura = $total_crises > 0 ? round(($total_com_aura / $total_crises) * 100) : 0;

arsort($contagem_gatilhos);
arsort($contagem_medicamentos);
$top_gatilhos = array_slice($contagem_gatilhos, 0, 5, true);
$top_medicamentos = array_slice($contagem_medicamentos, 0, 5, true);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório Clínico - Diário de Enxaqueca</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 24px 16px 48px;
            background: #1c1917;
            color: #1f2937;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            line-height: 1.45;
        }

        /* Barra de ações (oculta na impressão/PDF) */
        .barra-acoes {
            max-width: 900px;
            margin: 0 auto 18px;
            padding: 14px 18px;
            background: #292524;
            border: 1px solid #3f3a36;
            border-radius: 10px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            color: #f5f5f4;
        }

        .barra-esquerda,
        .barra-direita {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn-voltar {
            color: #d6d3d1;
            text-decoration: none;
            font-size: 14px;
            padding: 8px 12px;
            border-radius: 7px;
            border: 1px solid #44403c;
        }

        .btn-voltar:hover {
            background: #383330;
        }

        .select-periodo {
            padding: 8px 12px;
            border-radius: 7px;
            border: 1px solid #44403c;
            background: #1c1917;
            color: #f5f5f4;
            font-size: 14px;
        }

        .btn-imprimir {
            padding: 9px 16px;
            border: none;
            border-radius: 7px;
            background: #e1708a;
            color: #1c1917;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
        }

        .btn-imprimir:hover {
            opacity: 0.92;
        }

        /* Folha A4 do relatório */
        .folha-relatorio {
            max-width: 900px;
            margin: 0 auto;
            background: #ffffff;
            color: #111827;
            padding: 36px 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
        }

        .cabecalho-doc {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            padding-bottom: 16px;
            border-bottom: 2px solid #111827;
            margin-bottom: 22px;
        }

        .cabecalho-doc h1 {
            margin: 0 0 4px;
            font-size: 22px;
            color: #111827;
        }

        .cabecalho-doc p {
            margin: 2px 0;
            font-size: 13px;
            color: #4b5563;
        }

        .meta-doc {
            text-align: right;
            font-size: 12.5px;
            color: #374151;
        }

        .grid-kpis {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 24px;
        }

        .kpi-box {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 12px 14px;
            background: #f9fafb;
        }

        .kpi-box small {
            display: block;
            font-size: 11.5px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .kpi-box strong {
            display: block;
            margin-top: 4px;
            font-size: 20px;
            color: #111827;
        }

        .grid-resumos {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 26px;
        }

        .caixa-lista {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 14px 16px;
        }

        .caixa-lista h2 {
            margin: 0 0 10px;
            font-size: 14px;
            color: #111827;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 6px;
        }

        .lista-itens {
            list-style: none;
            padding: 0;
            margin: 0;
            font-size: 13px;
        }

        .lista-itens li {
            display: flex;
            justify-content: space-between;
            padding: 4px 0;
            border-bottom: 1px dashed #f3f4f6;
        }

        .lista-itens li:last-child {
            border-bottom: none;
        }

        .secao-titulo {
            margin: 0 0 10px;
            font-size: 15px;
            color: #111827;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th, td {
            border: 1px solid #d1d5db;
            padding: 8px 9px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f3f4f6;
            font-weight: 700;
            color: #111827;
        }

        tr {
            break-inside: avoid;
        }

        .badge-dor {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 999px;
            font-weight: 700;
            background: #f3f4f6;
            border: 1px solid #d1d5db;
        }

        .rodape-doc {
            margin-top: 24px;
            padding-top: 12px;
            border-top: 1px solid #e5e7eb;
            font-size: 11px;
            color: #6b7280;
            display: flex;
            justify-content: space-between;
        }

        @media (max-width: 720px) {
            .folha-relatorio {
                padding: 22px 18px;
            }
            .grid-kpis {
                grid-template-columns: repeat(2, 1fr);
            }
            .grid-resumos,
            .cabecalho-doc {
                grid-template-columns: 1fr;
                flex-direction: column;
            }
            .meta-doc {
                text-align: left;
            }
        }

        @media print {
            @page {
                size: A4;
                margin: 14mm;
            }

            body {
                background: #ffffff !important;
                padding: 0 !important;
            }

            .no-print {
                display: none !important;
            }

            .folha-relatorio {
                max-width: 100% !important;
                box-shadow: none !important;
                padding: 0 !important;
                border-radius: 0 !important;
            }
        }
    </style>
</head>
<body>

    <div class="barra-acoes no-print">
        <div class="barra-esquerda">
            <a href="historico.php" class="btn-voltar">← Voltar ao histórico</a>
            <form method="GET" action="relatorio.php" style="margin: 0;">
                <select name="periodo" class="select-periodo" onchange="this.form.submit()">
                    <?php foreach ($periodos_validos as $dias => $rotulo): ?>
                        <option value="<?php echo $dias; ?>" <?php echo $periodo === $dias ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($rotulo); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>

        <div class="barra-direita">
            <button type="button" class="btn-imprimir" onclick="window.print()">📄 Salvar em PDF / Imprimir</button>
        </div>
    </div>

    <div class="folha-relatorio">
        <div class="cabecalho-doc">
            <div>
                <h1>Relatório de Acompanhamento de Enxaqueca</h1>
                <p><strong>Paciente:</strong> <?php echo htmlspecialchars($usuario_nome_logado); ?></p>
                <p><strong>Período analisado:</strong> <?php echo htmlspecialchars($texto_periodo); ?></p>
            </div>
            <div class="meta-doc">
                <div><strong>Emitido em:</strong> <?php echo date('d/m/Y \à\s H:i'); ?></div>
                <div>Diário de Enxaqueca</div>
            </div>
        </div>

        <div class="grid-kpis">
            <div class="kpi-box">
                <small>Total de crises</small>
                <strong><?php echo $total_crises; ?></strong>
            </div>
            <div class="kpi-box">
                <small>Intensidade média</small>
                <strong><?php echo $media_intensidade; ?> / 10</strong>
            </div>
            <div class="kpi-box">
                <small>Pico máximo de dor</small>
                <strong><?php echo $intensidade_max; ?> / 10</strong>
            </div>
            <div class="kpi-box">
                <small>Crises com aura</small>
                <strong><?php echo $total_com_aura; ?> (<?php echo $percentual_aura; ?>%)</strong>
            </div>
        </div>

        <div class="grid-resumos">
            <div class="caixa-lista">
                <h2>Principais gatilhos relatados</h2>
                <?php if (empty($top_gatilhos)): ?>
                    <p style="font-size: 13px; color: #6b7280; margin: 0;">Nenhum gatilho registrado no período.</p>
                <?php else: ?>
                    <ul class="lista-itens">
                        <?php foreach ($top_gatilhos as $nome_g => $qtd): ?>
                            <li>
                                <span><?php echo htmlspecialchars($nome_g); ?></span>
                                <strong><?php echo $qtd; ?>x</strong>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <div class="caixa-lista">
                <h2>Medicamentos utilizados</h2>
                <?php if (empty($top_medicamentos)): ?>
                    <p style="font-size: 13px; color: #6b7280; margin: 0;">Nenhum medicamento registrado no período.</p>
                <?php else: ?>
                    <ul class="lista-itens">
                        <?php foreach ($top_medicamentos as $nome_m => $qtd): ?>
                            <li>
                                <span><?php echo htmlspecialchars($nome_m); ?></span>
                                <strong><?php echo $qtd; ?>x</strong>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>

        <h2 class="secao-titulo">Registro cronológico das crises</h2>

        <?php if ($total_crises === 0): ?>
            <p style="font-size: 13.5px; color: #4b5563;">Nenhuma crise encontrada neste período.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th style="width: 15%;">Data / Hora</th>
                        <th style="width: 9%;">Dor</th>
                        <th style="width: 15%;">Aura</th>
                        <th style="width: 23%;">Sintomas</th>
                        <th style="width: 20%;">Gatilhos</th>
                        <th style="width: 18%;">Medicamento</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($crises as $c): ?>
                        <?php
                            $teve_aura = in_array(strtolower(trim((string)($c['teve_aura'] ?? ''))), ['sim', '1', 'true'], true);
                            $texto_aura = $teve_aura
                                ? 'Sim' . (!empty($c['tipo_aura']) ? ' (' . $c['tipo_aura'] . ')' : '')
                                : 'Não';
                        ?>
                        <tr>
                            <td><?php echo date('d/m/Y H:i', strtotime($c['data_hora'])); ?></td>
                            <td><span class="badge-dor"><?php echo (int)$c['intensidade']; ?>/10</span></td>
                            <td><?php echo htmlspecialchars($texto_aura); ?></td>
                            <td><?php echo htmlspecialchars(!empty($c['sintomas']) ? $c['sintomas'] : '—'); ?></td>
                            <td><?php echo htmlspecialchars(!empty($c['gatilhos']) ? $c['gatilhos'] : '—'); ?></td>
                            <td><?php echo htmlspecialchars(!empty($c['medicamento']) ? $c['medicamento'] : '—'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <div class="rodape-doc">
            <span>Documento gerado pelo paciente para apoio em consulta médica.</span>
        </div>
    </div>

</body>
</html>