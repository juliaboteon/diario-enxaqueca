<?php
require 'auth.php';
date_default_timezone_set('America/Sao_Paulo');
?>
<!DOCTYPE html>
<html lang="pt-br" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entenda a Enxaqueca — Diário de Enxaqueca</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="logo-cerebro.png">
</head>

<body>
    <?php require 'navbar.php'; ?>

    <section class="abertura">
        <p class="abertura-indice">Guia rápido</p>
        <div class="abertura-texto">
            <h1>Entenda a enxaqueca</h1>
            <p>Explicações curtas sobre os termos do formulário, as fases da crise e os sinais que pedem avaliação
                médica.</p>
        </div>
        <div class="abertura-grafico" aria-hidden="true">
            <span></span><span></span><span></span><span></span><span></span>
        </div>
    </section>

    <main class="dashboard guia-container">

        <div class="guia-aviso-revisao" role="note">
            <strong>Nota de conteúdo:</strong> Este material é informativo e deve ser revisado por
            especialista antes da publicação definitiva.
        </div>

        <section class="analise-card guia-bloco">
            <div class="titulo-secao">
                <span>01</span>
                <h2>O que é e como a crise acontece</h2>
            </div>

            <p class="guia-intro">
                A enxaqueca é uma condição neurológica comum. Ela provoca crises de dor de cabeça que costumam vir
                acompanhadas de sensibilidade à luz, ao som, a cheiros e de enjoo. Cada pessoa apresenta um padrão
                próprio — por isso, registrar os episódios ajuda você e seu médico a enxergar o que se repete.
            </p>

            <h3 class="guia-subtitulo">As 4 fases mais comuns de uma crise</h3>
            <p class="guia-legenda-bloco">Nem toda crise passa por todas as etapas, mas reconhecê-las ajuda a agir mais
                cedo:</p>

            <div class="fases-grid">
                <article class="fase-item">
                    <span class="fase-num">1</span>
                    <div>
                        <strong>Pródromo</strong>
                        <p>Sinais horas ou dias antes da dor: cansaço, bocejos frequentes, mudança de apetite ou vontade
                            de ficar em silêncio.</p>
                    </div>
                </article>

                <article class="fase-item">
                    <span class="fase-num">2</span>
                    <div>
                        <strong>Aura</strong>
                        <p>Alterações neurológicas temporárias que podem surgir antes ou junto da dor, como luzes
                            piscando ou formigamento.</p>
                    </div>
                </article>

                <article class="fase-item">
                    <span class="fase-num">3</span>
                    <div>
                        <strong>Dor</strong>
                        <p>Geralmente em um lado da cabeça, pulsátil ou latejante, podendo piorar com esforço físico ou
                            movimento.</p>
                    </div>
                </article>

                <article class="fase-item">
                    <span class="fase-num">4</span>
                    <div>
                        <strong>Pós-dromo (recuperação)</strong>
                        <p>Sensação de esgotamento, lentidão ou fraqueza que pode durar até um ou dois dias depois que a
                            dor passa.</p>
                    </div>
                </article>
            </div>
        </section>

        <section class="analise-card guia-bloco" id="glossario">
            <div class="titulo-secao">
                <span>02</span>
                <h2>Glossário dos termos do registro</h2>
            </div>

            <div class="glossario-grid">
                <div class="glossario-item">
                    <strong>Aura</strong>
                    <p>Sintomas como pontos brilhantes, luzes piscando, manchas na visão, formigamento ou dificuldade
                        para falar. Costuma durar de 5 a 60 minutos.</p>
                </div>

                <div class="glossario-item">
                    <strong>Fotofobia</strong>
                    <p>Incômodo ou dor nos olhos diante da luz, mesmo em ambientes que parecem normais para outras
                        pessoas.</p>
                </div>

                <div class="glossario-item">
                    <strong>Fonofobia</strong>
                    <p>Sensibilidade aumentada a sons, fazendo conversas, música ou ruídos cotidianos parecerem altos
                        demais.</p>
                </div>

                <div class="glossario-item">
                    <strong>Osmofobia</strong>
                    <p>Intolerância a cheiros, como perfumes, comida sendo preparada, fumaça ou produtos de limpeza.</p>
                </div>

                <div class="glossario-item">
                    <strong>Náusea</strong>
                    <p>Sensação de enjoo ou estômago embrulhado durante a crise, acompanhada ou não de vômito.</p>
                </div>

                <div class="glossario-item">
                    <strong>Tontura</strong>
                    <p>Sensação de instabilidade, desequilíbrio ou de que o ambiente está girando.</p>
                </div>

                <div class="glossario-item">
                    <strong>Gatilho</strong>
                    <p>Fator ou situação que pode facilitar o início de uma crise em algumas pessoas. Varia de pessoa
                        para pessoa e nem sempre provoca dor.</p>
                </div>

                <div class="glossario-item">
                    <strong>Medicamento de crise</strong>
                    <p>Remédio tomado para aliviar a dor no momento da crise. Vale anotar o nome exato e a dose
                        utilizada.</p>
                </div>
            </div>
        </section>

        <section class="analise-card guia-bloco">
            <div class="titulo-secao">
                <span>03</span>
                <h2>Gatilhos mais comuns</h2>
            </div>

            <p class="guia-intro">
                Estes fatores costumam aparecer com frequência nos relatos clínicos, embora cada pessoa tenha seus
                próprios gatilhos:
            </p>

            <ul class="gatilhos-lista">
                <li>Sono irregular, dormir pouco ou dormir além do habitual</li>
                <li>Jejum prolongado ou pular refeições</li>
                <li>Estresse e ansiedade (incluindo o momento de relaxamento logo após o estresse)</li>
                <li>Variações hormonais, como o período menstrual / TPM</li>
                <li>Cafeína, tanto em excesso quanto na falta dela</li>
                <li>Bebidas alcoólicas</li>
                <li>Alimentos específicos, como queijos curados, embutidos e chocolate</li>
                <li>Exposição prolongada a telas, brilho intenso ou luz forte</li>
                <li>Mudanças bruscas de clima ou temperatura</li>
            </ul>
        </section>

        <section class="analise-card guia-alerta" id="alerta">
            <div class="titulo-secao">
                <span>04</span>
                <h2>Quando procurar atendimento de urgência</h2>
            </div>

            <p class="guia-alerta-intro">
                Procure um <strong>pronto-socorro</strong> ou acione o <strong>SAMU (192)</strong> imediatamente se
                notar qualquer um destes sinais:
            </p>

            <ul class="alerta-lista">
                <li><strong>A pior dor de cabeça da sua vida</strong>, ou uma dor que começa de repente e atinge força
                    máxima em segundos ou poucos minutos</li>
                <li><strong>Sintomas neurológicos novos</strong>, como fraqueza ou dormência em um lado do corpo,
                    dificuldade para falar, confusão mental, visão dupla ou perda de visão</li>
                <li><strong>Febre acompanhada de rigidez na nuca</strong></li>
                <li><strong>Dor de cabeça após uma batida ou queda</strong></li>
                <li><strong>Crise que muda de padrão</strong>, ficando muito diferente das anteriores em intensidade,
                    duração ou sintomas</li>
                <li><strong>Dor de cabeça que surge após os 50 anos</strong>, principalmente se for a primeira vez</li>
                <li><strong>Crise que dura mais de 72 horas</strong> ou que
                    não responde ao tratamento habitual</li>
            </ul>

            <p class="guia-alerta-rodape">
                Em caso de dúvida, procure avaliação presencial. Não espere a crise passar para buscar ajuda.
            </p>
        </section>

        <section class="guia-rodape-grid">
            <article class="analise-card guia-bloco">
                <div class="titulo-secao">
                    <span>05</span>
                    <h2>Importante sobre o uso deste diário</h2>
                </div>
                <ul class="lista-simples">
                    <li>Este site <strong>não substitui consulta médica</strong> e não realiza diagnóstico.</li>
                    <li>Os gráficos organizam seus registros para facilitar a conversa com o profissional de saúde.</li>
                    <li>Não altere ou interrompa medicamentos por conta própria.</li>
                    <li>Se precisar usar analgésicos muitos dias no mês, converse com seu médico: o uso frequente pode
                        gerar cefaleia por uso excessivo de medicação.</li>
                </ul>
            </article>

            <article class="analise-card guia-bloco">
                <div class="titulo-secao">
                    <span>06</span>
                    <h2>Fontes e referências</h2>
                </div>
                <p class="guia-intro">
                    Conteúdo estruturado com base nas diretrizes educativas sobre cefaleias primárias e sinais de alerta
                    clínico.
                </p>
                <div class="fonte-placeholder">
                    <a href="https://sbcefaleia.com.br/" target="_blank" style="text-decoration: none; color: var(--texto-suave)" >Sociedade Brasileira de Cefaleia (SBCe)</a>.
                </div>
            </article> 
        </section>

    </main>

    <script src="./script.js"></script>
</body>

</html>