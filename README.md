# 🧠 Diário de Enxaqueca

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=flat-square&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6+-F7DF1E?style=flat-square&logo=javascript&logoColor=black)
![Chart.js](https://img.shields.io/badge/Chart.js-Visualização-FF6384?style=flat-square&logo=chartdotjs&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-Responsivo-1572B6?style=flat-square&logo=css3&logoColor=white)

Aplicação web responsiva para registro, acompanhamento e análise clínica de crises de enxaqueca, desenvolvida para auxiliar pacientes na identificação de gatilhos, padrões temporais e associações climáticas para apoio em consultas médicas.

> **Aviso:** Este sistema tem caráter estritamente informativo e de automonitoramento. Os gráficos exibem associações estatísticas entre registros, não relação de causa e efeito, e não substituem avaliação médica.

---

## Funcionalidades

- **Registro detalhado de crises:** Escala de intensidade da dor (0 a 10, com seletor numérico no desktop e slider tátil no mobile), data e hora de início, medicamentos utilizados, sintomas associados, presença de aura e gatilhos.
- **Histórico e calendário Heatmap:** Visualização mensal codificada por intensidade da dor, painel de resumo diário ao selecionar uma data, filtros por mês/termo e ações rápidas para editar ou excluir registros.
- **Análise clínica interativa:** Indicadores do período (7 dias, 30 dias ou 3 meses) e gráficos de distribuição por turno do dia, gatilhos mais frequentes, impacto médio na intensidade da dor e recorrência por dia da semana.
- **Associação com dados climáticos:** Cruzamento automático das crises com dados meteorológicos (dispersão de intensidade × variação de pressão em 24h com linha de tendência opcional, tendência de pressão, faixas de umidade relativa e temperatura), liberado a partir de 10 registros válidos.
- **Guia educativo:** Seção dedicada às fases da enxaqueca, glossário de termos clínicos (como aura e fotofobia) e sinais de alerta.
- **Acessibilidade e privacidade:** Alternância entre **Modo Claro** e **Modo Escuro**, navegação mobile adaptada (barra inferior fixa e menu gaveta), suporte a `prefers-reduced-motion` e isolamento de dados por usuário autenticado, sem armazenar ou expor coordenadas exatas de localização.

---

## Tecnologias Utilizadas

| Camada | Tecnologias |
| :--- | :--- |
| **Back-end** | PHP 8+, PDO (Prepared Statements), Sessões |
| **Banco de Dados** | MySQL / MariaDB |
| **Front-end** | HTML5, CSS3 (Custom Properties, Grid/Flexbox), JavaScript (ES6+) |
| **Gráficos** | Chart.js |
| **Integrações** | API Meteorológica (pressão atmosférica, umidade e temperatura) |

---

## Estrutura do Projeto

```text
diario-enxaqueca/
├── index.php          # Página principal: formulário de registro e histórico com heatmap
├── graficos.php       # Painel de análise clínica e gráficos de associação climática
├── entenda.php        # Guia educativo, glossário e sinais de alerta
├── navbar.php         # Cabeçalho responsivo, navegação mobile e seletor de tema
├── auth.php           # Controle de autenticação e sessão do usuário
├── db.php             # Conexão PDO com o banco de dados
├── script.js          # Interações de formulário, slider mobile, drawer e API de clima
├── style.css          # Estilos globais, temas claro/escuro e responsividade
└── logo-cerebro.png   # Identidade visual da aplicação
```

---

## Como Executar Localmente

### Opção 1: Usando XAMPP (Recomendado)

1. **Instale e inicie os serviços:**
   - Baixe e abra o **XAMPP Control Panel** e inicie os módulos **Apache** e **MySQL**.

2. **Coloque o projeto na pasta do servidor:**
   - Clone ou extraia a pasta do projeto dentro do diretório `htdocs` do XAMPP (ex.: `C:\xampp\htdocs\diario-enxaqueca`).

3. **Crie o banco de dados:**
   - Acesse `http://localhost/phpmyadmin` no navegador.
   - Crie um banco de dados chamado `diario_enxaqueca` (ou importe diretamente o arquivo `schema.sql` na aba **Importar**).

4. **Configure a conexão e a API:**
   - Abra o arquivo `db.php` e verifique se o usuário (`root`), senha (vazia por padrão no XAMPP) e nome do banco conferem com o seu ambiente.
   - *(Opcional)* Configure sua chave/endpoint da API de clima para habilitar a coleta automática dos dados meteorológicos.

5. **Acesse no navegador:**
   - Abra `http://localhost/diario-enxaqueca` e crie sua conta na tela inicial.

---

### Opção 2: Servidor embutido do PHP (Alternativa)

Caso já tenha PHP e MySQL configurados diretamente no sistema:

```bash
git clone [https://github.com/seu-usuario/diario-enxaqueca.git](https://github.com/seu-usuario/diario-enxaqueca.git)
cd diario-enxaqueca
php -S localhost:8000
