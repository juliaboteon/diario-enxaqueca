<?php
require 'auth.php';
require 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM crises WHERE id = ? AND usuario_id = ?";
    $stmt = $pdo->prepare($sql);

    if ($stmt->execute([$id, $usuario_id_logado])) {
        header("Location: historico.php?sucesso=3");
        exit;
    }
}

header("Location: historico.php");
exit;