<?php
require 'auth.php';
verificarCsrf();
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $data_crise = $_POST['data_crise'];
    $hora_crise = $_POST['hora_crise'];

    $data_hora_final = $data_crise . ' ' . $hora_crise . ':00';
    $intensidade = $_POST['intensidade'];

    // Processa Sintomas + campo "Outros"
    $lista_sintomas = $_POST['sintomas'] ?? [];
    $sintoma_outro = trim($_POST['sintoma_outro_texto'] ?? '');
    if (in_array('Outros', $lista_sintomas) && $sintoma_outro !== '') {
        $lista_sintomas = array_diff($lista_sintomas, ['Outros']);
        $lista_sintomas[] = "Outros: " . $sintoma_outro;
    }
    $sintomas = implode(", ", $lista_sintomas);

    $teve_aura = isset($_POST['teve_aura']) ? $_POST['teve_aura'] : 'nao';
    $tipo_aura = isset($_POST['tipo_aura']) ? implode(", ", $_POST['tipo_aura']) : "";
    $medicamento = $_POST['medicamento'];

    $temperatura = !empty($_POST['temperatura']) ? $_POST['temperatura'] : null;
    $pressao = !empty($_POST['pressao']) ? $_POST['pressao'] : null;
    $umidade = !empty($_POST['umidade']) ? $_POST['umidade'] : null;

    // Processa Gatilhos + campo "Outros"
    $lista_gatilhos = $_POST['gatilhos'] ?? [];
    $gatilho_outro = trim($_POST['gatilho_outro_texto'] ?? '');
    if (in_array('Outros', $lista_gatilhos) && $gatilho_outro !== '') {
        $lista_gatilhos = array_diff($lista_gatilhos, ['Outros']);
        $lista_gatilhos[] = "Outros: " . $gatilho_outro;
    }
    $gatilhos = implode(", ", $lista_gatilhos);

$sql = "INSERT INTO crises (usuario_id, data_hora, intensidade, sintomas, gatilhos, teve_aura, tipo_aura, medicamento, temperatura, pressao, umidade) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);

if ($stmt->execute([$usuario_id_logado, $data_hora_final, $intensidade, $sintomas, $gatilhos, $teve_aura, $tipo_aura, $medicamento, $temperatura, $pressao, $umidade])) {
        header("Location: historico.php?sucesso=1");
        exit;
    } else {
        echo "Erro ao gravar na base de dados.";
    }
}
?>