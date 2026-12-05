<?php
date_default_timezone_set('America/Sao_Paulo');
header('Content-Type: application/json; charset=utf-8');

require 'db.php';
require 'auth.php';

$metodo = $_SERVER['REQUEST_METHOD'];

// --- GET: Consultar histórico recente ou resumo clínico ---
if ($metodo === 'GET') {
    $acao = $_GET['acao'] ?? 'listar';
    $dias = isset($_GET['dias']) ? max(1, min(365, (int)$_GET['dias'])) : 30;

    $inicio = (new DateTime('today'))->modify('-' . ($dias - 1) . ' days')->format('Y-m-d 00:00:00');

    $sql = "SELECT id, data_hora, intensidade, sintomas, gatilhos, teve_aura, tipo_aura, medicamento
            FROM crises
            WHERE usuario_id = ? AND data_hora >= ?
            ORDER BY data_hora DESC
            LIMIT 50";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$usuario_id_logado, $inicio]);
    $crises = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($acao === 'resumo') {
        $total = count($crises);
        $soma = array_sum(array_column($crises, 'intensidade'));
        $media = $total > 0 ? round($soma / $total, 1) : 0;

        echo json_encode([
            'periodo_dias' => $dias,
            'total_crises' => $total,
            'intensidade_media' => $media,
            'ultimos_registros' => array_slice($crises, 0, 5)
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    echo json_encode([
        'periodo_dias' => $dias,
        'total' => count($crises),
        'crises' => $crises
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// --- POST: Registrar nova crise via ferramenta WebMCP ---
if ($metodo === 'POST') {
    $dados = json_decode(file_get_contents('php://input'), true);
    if (!is_array($dados)) {
        http_response_code(400);
        echo json_encode(['erro' => 'JSON inválido.'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Validação do token CSRF da sessão atual
    $token_recebido = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($dados['csrf_token'] ?? '');
    if (empty($csrf_token) || !hash_equals($csrf_token, $token_recebido)) {
        http_response_code(403);
        echo json_encode(['erro' => 'Token CSRF inválido.'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $intensidade = isset($dados['intensidade']) ? (int)$dados['intensidade'] : -1;
    if ($intensidade < 0 || $intensidade > 10) {
        http_response_code(422);
        echo json_encode(['erro' => 'A intensidade deve ser um número entre 0 e 10.'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $data_hora = !empty($dados['data_hora'])
        ? date('Y-m-d H:i:s', strtotime($dados['data_hora']))
        : date('Y-m-d H:i:s');

    $sintomas = !empty($dados['sintomas']) && is_array($dados['sintomas'])
        ? implode(', ', array_map('trim', $dados['sintomas']))
        : '';

    $gatilhos = !empty($dados['gatilhos']) && is_array($dados['gatilhos'])
        ? implode(', ', array_map('trim', $dados['gatilhos']))
        : '';

    $teve_aura = (isset($dados['teve_aura']) && $dados['teve_aura'] === 'sim') ? 'sim' : 'nao';
    $tipo_aura = ($teve_aura === 'sim' && !empty($dados['tipo_aura']) && is_array($dados['tipo_aura']))
        ? implode(', ', array_map('trim', $dados['tipo_aura']))
        : '';

    $medicamento = trim($dados['medicamento'] ?? '');

    $sql = "INSERT INTO crises (usuario_id, data_hora, intensidade, sintomas, gatilhos, teve_aura, tipo_aura, medicamento)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $usuario_id_logado,
        $data_hora,
        $intensidade,
        $sintomas,
        $gatilhos,
        $teve_aura,
        $tipo_aura,
        $medicamento
    ]);

    echo json_encode([
        'sucesso' => true,
        'id' => (int)$pdo->lastInsertId(),
        'mensagem' => 'Crise registrada com sucesso no diário.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

http_response_code(405);
echo json_encode(['erro' => 'Método não permitido.'], JSON_UNESCAPED_UNICODE);