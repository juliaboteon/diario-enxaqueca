<?php
require 'auth.php';
verificarCsrf();
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $data_crise = $_POST['data_crise'];
    $hora_crise = $_POST['hora_crise'];

    $data_hora_final = $data_crise . ' ' . $hora_crise . ':00';
    $intensidade = $_POST['intensidade'];
    $teve_aura = isset($_POST['teve_aura']) ? $_POST['teve_aura'] : 'nao';
    $sintomas = isset($_POST['sintomas']) ? implode(", ", $_POST['sintomas']) : "";

    $tipo_aura = isset($_POST['tipo_aura']) ? implode(", ", $_POST['tipo_aura']) : "";

    $medicamento = $_POST['medicamento'];
    $gatilhos = isset($_POST['gatilhos']) ? implode(", ", $_POST['gatilhos']) : "";

    $sql = "UPDATE crises SET data_hora = ?, intensidade = ?, sintomas = ?, gatilhos = ?, teve_aura = ?, tipo_aura = ?, medicamento = ? WHERE id = ? AND usuario_id = ?";
    $stmt = $pdo->prepare($sql);

    if ($stmt->execute([$data_hora_final, $intensidade, $sintomas, $gatilhos, $teve_aura, $tipo_aura, $medicamento, $id, $usuario_id_logado])) {
        header("Location: historico.php?sucesso=2");
        exit;
    } else {
        echo "Erro ao atualizar a base de dados.";
    }
}
?>