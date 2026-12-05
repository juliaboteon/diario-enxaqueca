const temaSalvo = localStorage.getItem('theme');

    if (temaSalvo === 'light') {
        document.documentElement.removeAttribute('data-theme');
    } else {
        localStorage.setItem('theme', 'dark'); 
    }

    function alternarTema() {
        const html = document.documentElement;
        
        if (html.getAttribute('data-theme') === 'dark') {
            html.removeAttribute('data-theme'); 
            localStorage.setItem('theme', 'light');
        } else {
            html.setAttribute('data-theme', 'dark'); 
            localStorage.setItem('theme', 'dark');
        }
    }

    const radioSim = document.getElementById('radio-aura-sim');
    const radioNao = document.getElementById('radio-aura-nao');
    const painelAura = document.getElementById('opcoes-aura');

    if (radioSim && radioNao && painelAura) {
        radioSim.addEventListener('change', function() {
            if(this.checked) {
                painelAura.style.display = 'block';
            }
        });

        radioNao.addEventListener('change', function() {
            if(this.checked) {
                painelAura.style.display = 'none';
                painelAura.querySelectorAll('input[type="checkbox"]').forEach(cb => cb.checked = false);
            }
        });
    }

document.addEventListener('DOMContentLoaded', () => {
    const alertaSucesso = document.querySelector('.sucesso');
    
    if (alertaSucesso) {
        setTimeout(() => {
            alertaSucesso.style.transition = "opacity 0.5s ease";
            alertaSucesso.style.opacity = "0";
            
            setTimeout(() => {
                alertaSucesso.remove();
            }, 500);
            
        }, 4000);

        const url = new URL(window.location);
        if (url.searchParams.has('sucesso')) {
            url.searchParams.delete('sucesso');
            window.history.replaceState(null, '', url);
        }
    }
});


document.addEventListener('DOMContentLoaded', () => {
    const inputData = document.querySelector('input[name="data_crise"]');
    const inputHora = document.querySelector('input[name="hora_crise"]');
    
    function buscarClimaHistorico() {
        if (!inputData.value || !inputHora.value || !navigator.geolocation) return;

        navigator.geolocation.getCurrentPosition((posicao) => {
            const lat = posicao.coords.latitude;
            const lon = posicao.coords.longitude;

            const dataHoraCrise = new Date(`${inputData.value}T${inputHora.value}`);
            const dataGatilho = new Date(dataHoraCrise.getTime() - (24 * 60 * 60 * 1000));

            const ano = dataGatilho.getFullYear();
            const mes = String(dataGatilho.getMonth() + 1).padStart(2, '0');
            const dia = String(dataGatilho.getDate()).padStart(2, '0');
            const dataFormatada = `${ano}-${mes}-${dia}`;
            const horaGatilho = dataGatilho.getHours();

            const hoje = new Date();
            const diferencaDias = Math.floor((hoje - dataGatilho) / (1000 * 60 * 60 * 24));

            let url;
            if (diferencaDias > 7) {
                url = `https://archive-api.open-meteo.com/v1/archive?latitude=${lat}&longitude=${lon}&start_date=${dataFormatada}&end_date=${dataFormatada}&hourly=temperature_2m,relative_humidity_2m,surface_pressure`;
            } else {
                url = `https://api.open-meteo.com/v1/forecast?latitude=${lat}&longitude=${lon}&start_date=${dataFormatada}&end_date=${dataFormatada}&hourly=temperature_2m,relative_humidity_2m,surface_pressure`;
            }

            document.getElementById('temperatura').value = '';
            document.getElementById('pressao').value = '';
            document.getElementById('umidade').value = '';

            fetch(url)
                .then(resposta => {
                    if (!resposta.ok) throw new Error(`Erro HTTP: ${resposta.status}`);
                    return resposta.json();
                })
                .then(dados => {
                    if (dados.hourly && dados.hourly.temperature_2m[horaGatilho] !== undefined) {
                        const temp = dados.hourly.temperature_2m[horaGatilho];
                        const press = dados.hourly.surface_pressure[horaGatilho];
                        const hum = dados.hourly.relative_humidity_2m[horaGatilho];
                        
                        document.getElementById('temperatura').value = temp;
                        document.getElementById('pressao').value = press;
                        document.getElementById('umidade').value = hum;
                        
                        console.log(`Clima capturado (${dataFormatada} às ${horaGatilho}h): ${temp}°C | ${press}hPa | ${hum}%`);
                    }
                })
                .catch(erro => console.error("Falha ao buscar clima:", erro));
        }, (erro) => {
            console.warn("Geolocalização desativada.");
        });
    }

    if (inputData && inputHora) {
        inputData.addEventListener('change', buscarClimaHistorico);
        inputHora.addEventListener('change', buscarClimaHistorico);
        buscarClimaHistorico();
    }
});
const rangeDor = document.getElementById('range-dor');
const sliderNumero = document.getElementById('slider-numero');
const sliderDescricao = document.getElementById('slider-descricao');
const radiosIntensidade = document.querySelectorAll('input[name="intensidade"]');

if (rangeDor && sliderNumero && sliderDescricao) {
    function atualizarSliderDor(valor, marcarRadio = true) {
        const nivel = parseInt(valor, 10);
        sliderNumero.textContent = nivel;

        sliderNumero.classList.remove('dor-leve', 'dor-moderada', 'dor-intensa');
        if (nivel === 0) {
            sliderDescricao.textContent = 'Sem dor';
            sliderNumero.classList.add('dor-leve');
        } else if (nivel <= 3) {
            sliderDescricao.textContent = 'Dor leve';
            sliderNumero.classList.add('dor-leve');
        } else if (nivel <= 7) {
            sliderDescricao.textContent = 'Dor moderada';
            sliderNumero.classList.add('dor-moderada');
        } else {
            sliderDescricao.textContent = 'Dor intensa';
            sliderNumero.classList.add('dor-intensa');
        }

        if (marcarRadio) {
            const radioCorrespondente = document.querySelector(`input[name="intensidade"][value="${nivel}"]`);
            if (radioCorrespondente) {
                radioCorrespondente.checked = true;
            }
        }
    }

    // Só marca o valor no formulário quando você mexer no slider
    rangeDor.addEventListener('input', (e) => atualizarSliderDor(e.target.value, true));
    rangeDor.addEventListener('change', (e) => atualizarSliderDor(e.target.value, true));

    // Mantém o slider sincronizado se você clicar nos quadrados pelo computador
    radiosIntensidade.forEach(radio => {
        radio.addEventListener('change', (e) => {
            rangeDor.value = e.target.value;
            atualizarSliderDor(e.target.value, false);
        });
    });

    // Ao abrir a página, atualiza apenas o visual do slider sem pré-selecionar o 5
    const radioInicial = document.querySelector('input[name="intensidade"]:checked');
    if (radioInicial) {
        rangeDor.value = radioInicial.value;
        atualizarSliderDor(radioInicial.value, false);
    } else {
        atualizarSliderDor(rangeDor.value, false);
    }
}

function alternarExtras(botao) {
    const anterior = botao.previousElementSibling;
    const extras = anterior.classList.contains('opcoes-extras')
        ? anterior
        : anterior.querySelector('.opcoes-extras');
    if (!extras) return;

    const aberto = extras.classList.toggle('aberto');
    botao.textContent = aberto ? '− Ver menos' : '+ Ver mais opções';
}

function configurarCampoOutros(idCheck, idInput) {
    const check = document.getElementById(idCheck);
    const input = document.getElementById(idInput);
    if (check && input) {
        check.addEventListener('change', () => {
            input.style.display = check.checked ? 'block' : 'none';
            if (check.checked) input.focus();
        });
    }
}

function alternarExtras(botao) {
    const anterior = botao.previousElementSibling;
    const extras = anterior.classList.contains('opcoes-extras')
        ? anterior
        : anterior.querySelector('.opcoes-extras');
    if (!extras) return;

    const aberto = extras.classList.toggle('aberto');
    botao.textContent = aberto ? '− Ver menos' : '+ Ver mais opções';
}

function configurarCampoOutros(idCheck, idInput) {
    const check = document.getElementById(idCheck);
    const input = document.getElementById(idInput);
    if (check && input) {
        check.addEventListener('change', () => {
            input.style.display = check.checked ? 'block' : 'none';
            if (check.checked) input.focus();
        });
    }
}

configurarCampoOutros('check-sintoma-outros', 'input-sintoma-outros');
configurarCampoOutros('check-gatilho-outros', 'input-gatilho-outros');

document.addEventListener("DOMContentLoaded", () => {
  const btnAbrir = document.getElementById("btnMenuMobile");
  const btnFechar = document.getElementById("btnFecharMenuMobile");
  const drawer = document.getElementById("drawerMenuMobile");
  const backdrop = document.getElementById("backdropMenuMobile");

  if (!btnAbrir || !drawer || !backdrop) return;

  function abrirDrawer() {
    drawer.hidden = false;
    backdrop.hidden = false;
    btnAbrir.setAttribute("aria-expanded", "true");
  }

  function fecharDrawer() {
    drawer.hidden = true;
    backdrop.hidden = true;
    btnAbrir.setAttribute("aria-expanded", "false");
  }

  btnAbrir.addEventListener("click", abrirDrawer);
  if (btnFechar) btnFechar.addEventListener("click", fecharDrawer);
  backdrop.addEventListener("click", fecharDrawer);

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && !drawer.hidden) {
      fecharDrawer();
      btnAbrir.focus();
    }
  });
});