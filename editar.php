<?php
date_default_timezone_set('America/Sao_Paulo');
require 'db.php';
require 'auth.php';

if (!isset($_GET['id'])) {
    header("Location: historico.php");
    exit;
}

$id = (int)$_GET['id'];

$sql = "SELECT * FROM crises WHERE id = ? AND usuario_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id, $usuario_id_logado]);
$crise = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$crise) {
    header("Location: historico.php");
    exit;
}

$sintomas_gravados = [];
if (!empty($crise['sintomas'])) {
    $sintomas_gravados = array_map('trim', explode(',', $crise['sintomas']));
}

$tipos_aura_gravados = [];
if (!empty($crise['tipo_aura'])) {
    $tipos_aura_gravados = array_map('trim', explode(',', $crise['tipo_aura']));
}

$gatilhos_salvos = [];
if (!empty($crise['gatilhos'])) {
    $gatilhos_salvos = array_map('trim', explode(',', $crise['gatilhos']));
}

$horario_formatado = !empty($crise['horario_inicio']) ? substr($crise['horario_inicio'], 0, 5) : '';
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Registro - Diário de Enxaqueca</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="logo-cerebro.png">
</head>

<body>
    <header class="cabecalho">
        <a class="marca" href="index.php">
            <img src="logo-cerebro.png" alt="Logo Cérebro" class="marca-imagem">
            <span>
                <strong>Diário de enxaqueca</strong>
                <small>Registro pessoal</small>
            </span>
        </a>

        <div class="cabecalho-direita">
            <button class="botao-tema" id="botao-tema" type="button" aria-label="Alternar tema">
                <span class="tema-claro">Claro</span>
                <span class="tema-escuro">Escuro</span>
            </button>
        </div>
    </header>

    <section class="abertura">
        <p class="abertura-indice">02 / EDITAR</p>
        <div class="abertura-texto">
            <h1>Atualizar registro</h1>
            <p>Modifique as informações da crise e salve para manter seu histórico clínico preciso.</p>
        </div>
    </section>

    <main class="dashboard" style="grid-template-columns: 1fr; max-width: 900px; justify-content: center;">

        <section class="painel-esquerdo" style="width: 100%;">
            <div class="card card-registro" style="border-top-color: var(--rosa);">
                <div class="titulo-secao">
                    <span style="color: var(--rosa);">✎</span>
                    <h2>Editar crise</h2>
                </div>

                <form action="atualiza.php" method="POST" id="formCrise">
                    <input type="hidden" name="id" value="<?php echo (int)$crise['id']; ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">

                    <div class="campo-full">
                        <label>Intensidade da dor</label>
                        <div class="escala-dor">
                            <?php for ($i = 0; $i <= 10; $i++): ?>
                                <label class="item-dor">
                                    <input type="radio" name="intensidade" value="<?php echo $i; ?>" <?php echo ($crise['intensidade'] == $i) ? 'checked' : ''; ?> required>
                                    <span class="numero-dor"><?php echo $i; ?></span>
                                </label>
                            <?php endfor; ?>
                        </div>
                        <div class="legendas-dor">
                            <span class="legenda-leve">Leve</span>
                            <span class="legenda-moderada">Moderada</span>
                            <span class="legenda-intensa">Intensa</span>
                        </div>
                    </div>

                    <div class="campo-metade">
                        <label>Quando começou a crise?</label>
                        <div style="display: flex; gap: 10px;">
                            <input type="date" name="data_crise" value="<?php echo date('Y-m-d', strtotime($crise['data_hora'])); ?>" required style="flex: 1;">
                            <input type="time" name="hora_crise" value="<?php echo date('H:i', strtotime($crise['data_hora'])); ?>" required style="flex: 1;">
                        </div>
                    </div>

                    <div class="campo-metade">
                        <label for="medicamento">Medicamento tomado</label>
                        <input type="text" id="medicamento" name="medicamento" list="lista-medicamentos" value="<?php echo htmlspecialchars($crise['medicamento']); ?>" placeholder="Ex: Dipirona, Neosaldina..." autocomplete="off">
                        
                        <datalist id="lista-medicamentos">
                            <option value="Nenhum">
                            <option value="Dipirona">
                            <option value="Paracetamol">
                            <option value="Ibuprofeno">
                            <option value="Neosaldina">
                            <option value="Torsilax">
                            <option value="Sumatriptana">
                            <option value="Naratriptana">
                        </datalist>
                    </div>

                    <div class="campo-full">
                        <label>Sintomas percebidos</label>
                        <div class="grupo-checkbox">
                            <label class="checkbox-item"><input type="checkbox" name="sintomas[]" value="Fotofobia"
                                    <?php echo in_array("Fotofobia", $sintomas_gravados, true) ? 'checked' : ''; ?>><span
                                    class="checkbox-texto">Fotofobia (Luz)</span></label>
                            <label class="checkbox-item"><input type="checkbox" name="sintomas[]" value="Fonofobia"
                                    <?php echo in_array("Fonofobia", $sintomas_gravados, true) ? 'checked' : ''; ?>><span
                                    class="checkbox-texto">Fonofobia (Som)</span></label>
                            <label class="checkbox-item"><input type="checkbox" name="sintomas[]" value="Osmofobia"
                                    <?php echo in_array("Osmofobia", $sintomas_gravados, true) ? 'checked' : ''; ?>><span
                                    class="checkbox-texto">Osmofobia (Odores)</span></label>
                            <label class="checkbox-item"><input type="checkbox" name="sintomas[]" value="Náusea" <?php echo in_array("Náusea", $sintomas_gravados, true) ? 'checked' : ''; ?>><span
                                    class="checkbox-texto">Náusea</span></label>
                            <label class="checkbox-item"><input type="checkbox" name="sintomas[]" value="Tontura" <?php echo in_array("Tontura", $sintomas_gravados, true) ? 'checked' : ''; ?>><span
                                    class="checkbox-texto">Tontura</span></label>
                            <label class="checkbox-item"><input type="checkbox" name="sintomas[]" value="Dor no pescoço" <?php echo in_array("Dor no pescoço", $sintomas_gravados, true) ? 'checked' : ''; ?>><span
                                    class="checkbox-texto">Dor no pescoço</span></label>
                            <label class="checkbox-item"><input type="checkbox" name="sintomas[]" value="Bocejos" <?php echo in_array("Bocejos", $sintomas_gravados, true) ? 'checked' : ''; ?>><span
                                    class="checkbox-texto">Bocejos excessivos</span></label>
                            <label class="checkbox-item"><input type="checkbox" name="sintomas[]" value="Dificuldade de concentração" <?php echo in_array("Dificuldade de concentração", $sintomas_gravados, true) ? 'checked' : ''; ?>><span
                                    class="checkbox-texto">Dificuldade de concentração</span></label>
                            <label class="checkbox-item"><input type="checkbox" name="sintomas[]" value="Apetite" <?php echo in_array("Apetite", $sintomas_gravados, true) ? 'checked' : ''; ?>><span
                                    class="checkbox-texto">Alterações no apetite</span></label>
                            <label class="checkbox-item"><input type="checkbox" name="sintomas[]" value="Outros" <?php echo in_array("Outros", $sintomas_gravados, true) ? 'checked' : ''; ?>><span
                                    class="checkbox-texto">Outros</span></label>
                        </div>
                    </div>
                    
                    <div class="campo-full">
                        <label>Possíveis gatilhos (nas últimas 24h)</label>
                        <div class="grupo-checkbox">
                            <label class="checkbox-item">
                                <input type="checkbox" name="gatilhos[]" value="Privação de sono" <?php echo in_array("Privação de sono", $gatilhos_salvos, true) ? "checked" : ""; ?>>
                                <span class="checkbox-texto">Privação de sono (Dormiu mal)</span>
                            </label>
                            
                            <label class="checkbox-item">
                                <input type="checkbox" name="gatilhos[]" value="Jejum prolongado" <?php echo in_array("Jejum prolongado", $gatilhos_salvos, true) ? "checked" : ""; ?>>
                                <span class="checkbox-texto">Jejum prolongado</span>
                            </label>
                            
                            <label class="checkbox-item">
                                <input type="checkbox" name="gatilhos[]" value="Estresse" <?php echo in_array("Estresse", $gatilhos_salvos, true) ? "checked" : ""; ?>>
                                <span class="checkbox-texto">Estresse / Ansiedade</span>
                            </label>
                            
                            <label class="checkbox-item">
                                <input type="checkbox" name="gatilhos[]" value="Período Menstrual / TPM" <?php echo in_array("Período Menstrual / TPM", $gatilhos_salvos, true) ? "checked" : ""; ?>>
                                <span class="checkbox-texto">Período Menstrual / TPM</span>
                            </label>
                            
                            <label class="checkbox-item">
                                <input type="checkbox" name="gatilhos[]" value="Fadiga visual (Telas)" <?php echo in_array("Fadiga visual (Telas)", $gatilhos_salvos, true) ? "checked" : ""; ?>>
                                <span class="checkbox-texto">Fadiga visual (Telas)</span>
                            </label>
                            
                            <label class="checkbox-item">
                                <input type="checkbox" name="gatilhos[]" value="Chocolate" <?php echo in_array("Chocolate", $gatilhos_salvos, true) ? "checked" : ""; ?>>
                                <span class="checkbox-texto">Chocolate</span>
                            </label>

                            <label class="checkbox-item">
                                <input type="checkbox" name="gatilhos[]" value="Queijos curados" <?php echo in_array("Queijos curados", $gatilhos_salvos, true) ? "checked" : ""; ?>>
                                <span class="checkbox-texto">Queijos curados</span>
                            </label>

                            <label class="checkbox-item">
                                <input type="checkbox" name="gatilhos[]" value="Cafeína" <?php echo in_array("Cafeína", $gatilhos_salvos, true) ? "checked" : ""; ?>>
                                <span class="checkbox-texto">Cafeína</span>
                            </label>

                            <label class="checkbox-item">
                                <input type="checkbox" name="gatilhos[]" value="Álcool" <?php echo (in_array("Álcool", $gatilhos_salvos, true) || in_array("Bebida Alcoólica", $gatilhos_salvos, true)) ? "checked" : ""; ?>>
                                <span class="checkbox-texto">Álcool</span>
                            </label>

                            <label class="checkbox-item">
                                <input type="checkbox" name="gatilhos[]" value="Embutidos" <?php echo in_array("Embutidos", $gatilhos_salvos, true) ? "checked" : ""; ?>>
                                <span class="checkbox-texto">Embutidos</span>
                            </label>

                            <label class="checkbox-item">
                                <input type="checkbox" name="gatilhos[]" value="Frituras" <?php echo in_array("Frituras", $gatilhos_salvos, true) ? "checked" : ""; ?>>
                                <span class="checkbox-texto">Frituras</span>
                            </label>

                            <label class="checkbox-item">
                                <input type="checkbox" name="gatilhos[]" value="Ultraprocessados" <?php echo in_array("Ultraprocessados", $gatilhos_salvos, true) ? "checked" : ""; ?>>
                                <span class="checkbox-texto">Ultraprocessados</span>
                            </label>

                            <label class="checkbox-item">
                                <input type="checkbox" name="gatilhos[]" value="Outros" <?php echo in_array("Outros", $gatilhos_salvos, true) ? "checked" : ""; ?>>
                                <span class="checkbox-texto">Outros</span>
                            </label>
                        </div>
                    </div>

                    <div class="campo-metade">
                        <label class="label-aura">Teve aura antes da dor?</label>
                        <div class="grupo-checkbox">
                            <label class="checkbox-item">
                                <input type="radio" name="teve_aura" value="sim" id="radio-aura-sim" <?php echo ($crise['teve_aura'] == 'sim') ? 'checked' : ''; ?>>
                                <span class="checkbox-texto">Sim</span>
                            </label>
                            <label class="checkbox-item">
                                <input type="radio" name="teve_aura" value="nao" id="radio-aura-nao" <?php echo ($crise['teve_aura'] == 'nao' || empty($crise['teve_aura'])) ? 'checked' : ''; ?>>
                                <span class="checkbox-texto">Não</span>
                            </label>
                        </div>

                        <div id="opcoes-aura" class="opcoes-aura"
                            style="display: <?php echo ($crise['teve_aura'] == 'sim') ? 'block' : 'none'; ?>;">
                            <label class="label-tipo-aura">Qual o tipo de aura?</label>
                            <div class="grupo-checkbox grupo-aura">
                                <label class="checkbox-item"><input type="checkbox" name="tipo_aura[]"
                                        value="Aura Visual" <?php echo in_array("Aura Visual", $tipos_aura_gravados, true) ? 'checked' : ''; ?>><span class="checkbox-texto">Visual (Luzes)</span></label>
                                <label class="checkbox-item"><input type="checkbox" name="tipo_aura[]"
                                        value="Aura Sensitiva" <?php echo in_array("Aura Sensitiva", $tipos_aura_gravados, true) ? 'checked' : ''; ?>><span class="checkbox-texto">Sensitiva
                                        (Formigação)</span></label>
                                <label class="checkbox-item"><input type="checkbox" name="tipo_aura[]"
                                        value="Aura de Fala" <?php echo in_array("Aura de Fala", $tipos_aura_gravados, true) ? 'checked' : ''; ?>><span class="checkbox-texto">Fala
                                        (Dificuldade)</span></label>
                            </div>
                        </div>
                    </div>

                    <div class="campo-full" style="display: flex; flex-direction: row; gap: 15px; margin-top: 10px;">
                        <button type="submit" class="btn-salvar" style="flex: 2; margin-top: 0;">Salvar
                            alterações</button>
                        <a href="historico.php" class="btn-salvar"
                            style="flex: 1; display: flex; align-items: center; justify-content: center; background: transparent; color: var(--texto); border: 1px solid var(--linha); text-decoration: none; margin-top: 0;">Cancelar</a>
                    </div>
                </form>
            </div>
        </section>

    </main>

    <script src="./script.js"></script>
</body>

</html>