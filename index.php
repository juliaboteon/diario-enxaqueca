<?php
date_default_timezone_set('America/Sao_Paulo');
require 'auth.php';
require 'db.php';

$sql = "INSERT INTO crises (usuario_id, data_hora, intensidade, teve_aura, tipo_aura, sintomas, gatilhos, medicamento)
        VALUES (:usuario_id, :data_hora, :intensidade, :teve_aura, :tipo_aura, :sintomas, :gatilhos, :medicamento)";

$mensagem = "";
if (isset($_GET['sucesso']) && $_GET['sucesso'] == 1) {
    if ($_GET['sucesso'] == 1) {
        $mensagem = "<p class='sucesso'>Registro salvo com sucesso!</p>";
    } elseif ($_GET['sucesso'] == 2) {
        $mensagem = "<p class='sucesso'>Registro atualizado com sucesso!</p>";
    } elseif ($_GET['sucesso'] == 3) {
        $mensagem = "<p class='sucesso' style='background-color: rgba(244, 67, 54, 0.1); color: #f44336;'>Registro apagado com sucesso!</p>";
    }
}

$sql = "SELECT * FROM crises ORDER BY data_hora DESC";
$stmt = $pdo->query($sql);
$historico_crises = $stmt->fetchAll(PDO::FETCH_ASSOC);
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

        <section class="painel-esquerdo">
            <div class="card card-registro">
                <div class="secao-cabecalho-wrapper">
                    <div class="titulo-secao">
                        <span>01</span>
                        <h2>Novo registro</h2>
                        <button type="button" id="btnInfoDiario" class="btn-info-circular"
                            aria-label="Como funciona o diário e privacidade dos seus dados"
                            title="Como funciona o diário e privacidade dos seus dados" aria-expanded="false"
                            aria-controls="popoverInfoDiario">i</button>
                    </div>

                    <div id="popoverInfoDiario" class="popover-info-diario" role="dialog"
                        aria-label="Como funciona o diário e privacidade dos seus dados" hidden>
                        <strong>Como funciona o diário e privacidade dos seus dados</strong>
                        <p>Seus registros ficam vinculados exclusivamente à sua conta e servem para identificar padrões
                            de dor, gatilhos e resposta aos medicamentos.</p>
                    </div>
                </div>
                <?php echo $mensagem; ?>

                <form action="processa.php" method="POST" id="formCrise">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                    <div class="campo-full">
                        <label>Intensidade da dor
                            <button type="button" class="dica-campo" aria-label="Ajuda sobre intensidade">?
                                <span class="dica-balao">0 = sem dor; 1–3 = leve; 4–7 = moderada; 8–10 =
                                    intensa/incapacitante.</span>
                            </button>
                            </label>
                            <div class="slider-dor-mobile">
                                <div class="slider-cabecalho">
                                    <span id="slider-numero" class="slider-badge dor-moderada">5</span>
                                    <span id="slider-descricao" class="slider-status">Dor moderada</span>
                                </div>

                                <input type="range" id="range-dor" min="0" max="10" step="1" value="5">

                                <div class="slider-marcadores">
                                    <span>0 (Sem dor)</span>
                                    <span>5</span>
                                    <span>10 (Máxima)</span>
                                </div>
                            </div>
                            <div class="escala-dor" class="escala-quadrados">
                                <?php for ($i = 0; $i <= 10; $i++): ?>
                                    <label class="item-dor">
                                        <input type="radio" name="intensidade" value="<?php echo $i; ?>" required>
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
                            <input type="date" name="data_crise" value="<?php echo date('Y-m-d'); ?>" required
                                style="flex: 1;">
                            <input type="time" name="hora_crise" value="<?php echo date('H:i'); ?>" required
                                style="flex: 1;">
                        </div>
                    </div>


                    <div class="campo-metade">
                        <label for="medicamento">Medicamento usado
                            <button type="button" class="dica-campo" aria-label="Ajuda sobre medicamento">?
                                <span class="dica-balao">Anote o nome do remédio e a dose tomada para avaliar o alívio
                                    na consulta.</span>
                            </button>
                        </label>
                        <input type="text" id="medicamento" name="medicamento" list="lista-medicamentos"
                            placeholder="Ex: Dipirona, Neosaldina..." autocomplete="off">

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
                        <label>Sintomas associados
                            <button type="button" class="dica-campo" aria-label="Ajuda sobre sintomas">?
                                <span class="dica-balao">Fotofobia = incômodo com luz; Fonofobia = com som; Osmofobia =
                                    com cheiros.</span>
                            </button>
                        </label>

                        <div class="grupo-checkbox">
                            <label class="checkbox-item">
                                <input type="checkbox" name="sintomas[]" value="Fotofobia">
                                <span class="checkbox-texto">Fotofobia (Sensibilidade à luz)</span>
                            </label>

                            <label class="checkbox-item">
                                <input type="checkbox" name="sintomas[]" value="Fonofobia">
                                <span class="checkbox-texto">Fonofobia (Sensibilidade ao som)</span>
                            </label>

                            <label class="checkbox-item">
                                <input type="checkbox" name="sintomas[]" value="Náusea / Enjoo">
                                <span class="checkbox-texto">Náusea / Enjoo</span>
                            </label>

                            <label class="checkbox-item">
                                <input type="checkbox" name="sintomas[]" value="Tontura">
                                <span class="checkbox-texto">Tontura / Vertigem</span>
                            </label>

                            <div class="opcoes-extras">
                                <label class="checkbox-item">
                                    <input type="checkbox" name="sintomas[]" value="Vômito">
                                    <span class="checkbox-texto">Vômito</span>
                                </label>

                                <label class="checkbox-item">
                                    <input type="checkbox" name="sintomas[]" value="Dificuldade de concentração">
                                    <span class="checkbox-texto">Dificuldade de concentração</span>
                                </label>

                                <label class="checkbox-item">
                                    <input type="checkbox" name="sintomas[]" value="Bocejos">
                                    <span class="checkbox-texto">Bocejos frequentes</span>
                                </label>

                                <label class="checkbox-item">
                                    <input type="checkbox" name="sintomas[]" value="Rigidez no pescoço">
                                    <span class="checkbox-texto">Rigidez no pescoço</span>
                                </label>

                                <label class="checkbox-item">
                                    <input type="checkbox" name="sintomas[]" value="Fadiga">
                                    <span class="checkbox-texto">Fadiga / Cansaço</span>
                                </label>

                                <label class="checkbox-item">
                                    <input type="checkbox" name="sintomas[]" value="Alteração de apetite">
                                    <span class="checkbox-texto">Alteração de apetite</span>
                                </label>

                                <label class="checkbox-item">
                                    <input type="checkbox" name="sintomas[]" value="Outros" id="check-sintoma-outros">
                                    <span class="checkbox-texto">Outros</span>
                                </label>
                            </div>
                        </div>

                        <button type="button" class="btn-ver-mais" onclick="alternarExtras(this)">+ Ver mais
                            opções</button>

                        <input type="text" name="sintoma_outro_texto" id="input-sintoma-outros"
                            placeholder="Qual outro sintoma?" style="display: none; margin-top: 10px;">
                    </div>
                    <div class="campo-full">
                        <label>Possíveis gatilhos
                            <button type="button" class="dica-campo" aria-label="Ajuda sobre gatilhos">?
                                <span class="dica-balao">Fatores nas últimas 24–48h que podem ter facilitado a
                                    crise.</span>
                            </button>
                        </label>

                        <div class="grupo-checkbox">
                            <label class="checkbox-item">
                                <input type="checkbox" name="gatilhos[]" value="Privação de sono">
                                <span class="checkbox-texto">Privação de sono (Dormiu mal)</span>
                            </label>

                            <label class="checkbox-item">
                                <input type="checkbox" name="gatilhos[]" value="Jejum prolongado">
                                <span class="checkbox-texto">Jejum prolongado</span>
                            </label>

                            <label class="checkbox-item">
                                <input type="checkbox" name="gatilhos[]" value="Estresse">
                                <span class="checkbox-texto">Estresse / Ansiedade</span>
                            </label>

                            <label class="checkbox-item">
                                <input type="checkbox" name="gatilhos[]" value="Período Menstrual / TPM">
                                <span class="checkbox-texto">Período Menstrual / TPM</span>
                            </label>

                            <div class="opcoes-extras">
                                <label class="checkbox-item">
                                    <input type="checkbox" name="gatilhos[]" value="Fadiga visual (Telas)">
                                    <span class="checkbox-texto">Fadiga visual (Telas)</span>
                                </label>


                                <label class="checkbox-item">
                                    <input type="checkbox" name="gatilhos[]" value="Chocolate">
                                    <span class="checkbox-texto">Chocolate</span>
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" name="gatilhos[]" value="Queijos curados">
                                    <span class="checkbox-texto">Queijos curados</span>
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" name="gatilhos[]" value="Cafeína">
                                    <span class="checkbox-texto">Cafeína</span>
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" name="gatilhos[]" value="Álcool">
                                    <span class="checkbox-texto">Álcool</span>
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" name="gatilhos[]" value="Embutidos">
                                    <span class="checkbox-texto">Embutidos</span>
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" name="gatilhos[]" value="Frituras">
                                    <span class="checkbox-texto">Frituras</span>
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" name="gatilhos[]" value="Ultraprocessados">
                                    <span class="checkbox-texto">Ultraprocessados</span>
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" name="gatilhos[]" value="Outros" id="check-gatilho-outros">
                                    <span class="checkbox-texto">Outros</span>
                                </label>
                            </div>
                        </div>

                        <button type="button" class="btn-ver-mais" onclick="alternarExtras(this)">+ Ver mais
                            opções</button>

                        <input type="text" name="gatilho_outro_texto" id="input-gatilho-outros"
                            placeholder="Qual outro gatilho?" style="display: none; margin-top: 10px;">
                    </div>

                    <div class="campo-metade">
                        <label class="label-aura">Teve aura?
                            <button type="button" class="dica-campo" aria-label="Ajuda sobre aura">?
                                <span class="dica-balao">Sintomas visuais (luzes, manchas) ou formigamento antes/durante
                                    a dor. <a href="entenda.php#glossario">Ver glossário</a></span>
                            </button>
                        </label>
                        <div class="grupo-checkbox">
                            <label class="checkbox-item"><input type="radio" name="teve_aura" value="sim"
                                    id="radio-aura-sim"><span class="checkbox-texto">Sim</span></label>
                            <label class="checkbox-item"><input type="radio" name="teve_aura" value="nao"
                                    id="radio-aura-nao" checked><span class="checkbox-texto">Não</span></label>
                        </div>

                        <div id="opcoes-aura" class="opcoes-aura" style="display: none;">
                            <label class="label-tipo-aura">Qual o tipo de aura?</label>
                            <div class="grupo-checkbox grupo-aura">
                                <label class="checkbox-item"><input type="checkbox" name="tipo_aura[]"
                                        value="Aura Visual"><span class="checkbox-texto">Visual (Luzes)</span></label>
                                <label class="checkbox-item"><input type="checkbox" name="tipo_aura[]"
                                        value="Aura Sensitiva"><span class="checkbox-texto">Sensitiva
                                        (Formigação)</span></label>
                                <label class="checkbox-item"><input type="checkbox" name="tipo_aura[]"
                                        value="Aura de Fala"><span class="checkbox-texto">Fala
                                        (Dificuldade)</span></label>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" id="temperatura" name="temperatura" value="">
                    <input type="hidden" id="pressao" name="pressao" value="">
                    <input type="hidden" id="umidade" name="umidade" value="">

                    <div class="campo-full" style="margin-top: 10px;">
                        <button type="submit" class="btn-salvar">Salvar registro</button>
                    </div>
                </form>
            </div>
        </section>

    </main>
    <script src="./script.js"></script>
    <script>
        (function () {
            const btnInfo = document.getElementById('btnInfoDiario');
            const popover = document.getElementById('popoverInfoDiario');
            if (!btnInfo || !popover) return;

            function fecharPopover() {
                popover.hidden = true;
                btnInfo.setAttribute('aria-expanded', 'false');
            }

            btnInfo.addEventListener('click', (e) => {
                e.stopPropagation();
                const abrir = popover.hidden;
                popover.hidden = !abrir;
                btnInfo.setAttribute('aria-expanded', String(abrir));
            });

            document.addEventListener('click', (e) => {
                if (!popover.hidden && !popover.contains(e.target) && e.target !== btnInfo) {
                    fecharPopover();
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !popover.hidden) {
                    fecharPopover();
                    btnInfo.focus();
                }
            });
        })();
    </script>
</body>

</html>