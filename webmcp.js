(function () {
  // Garante compatibilidade com navegadores que ainda não suportam WebMCP
  if (!("modelContext" in navigator) || typeof navigator.modelContext.registerTool !== "function") {
    return;
  }

  function obterCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    if (meta) return meta.getAttribute("content") || "";
    const input = document.querySelector('input[name="csrf_token"]');
    return input ? input.value : "";
  }

  // Ferramenta 1: Registrar nova crise
  navigator.modelContext.registerTool({
    name: "registrar_crise",
    description: "Registra um novo episódio de enxaqueca no Diário de Enxaqueca do usuário autenticado.",
    inputSchema: {
      type: "object",
      properties: {
        intensidade: {
          type: "integer",
          minimum: 0,
          maximum: 10,
          description: "Intensidade da dor de 0 (sem dor) a 10 (máxima)."
        },
        data_hora: {
          type: "string",
          description: "Data e hora de início no formato YYYY-MM-DD HH:MM (opcional; padrão é agora)."
        },
        sintomas: {
          type: "array",
          items: { type: "string" },
          description: "Lista de sintomas (ex: Fotofobia, Fonofobia, Osmofobia, Náusea, Tontura)."
        },
        gatilhos: {
          type: "array",
          items: { type: "string" },
          description: "Lista de gatilhos nas últimas 24h (ex: Privação de sono, Estresse, Chocolate, Cafeína, Álcool)."
        },
        teve_aura: {
          type: "string",
          enum: ["sim", "nao"],
          description: "Indica se houve aura antes da dor."
        },
        tipo_aura: {
          type: "array",
          items: { type: "string" },
          description: "Tipos de aura, se teve_aura for 'sim' (ex: Aura Visual, Aura Sensitiva, Aura de Fala)."
        },
        medicamento: {
          type: "string",
          description: "Nome do medicamento tomado (ex: Dipirona, Sumatriptana, Nenhum)."
        }
      },
      required: ["intensidade"]
    },
    async execute(args) {
      const resposta = await fetch("api_crises.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-Token": obterCsrfToken()
        },
        body: JSON.stringify(args)
      });

      const resultado = await resposta.json();
      if (!resposta.ok) {
        throw new Error(resultado.erro || "Falha ao registrar crise.");
      }

      return {
        content: [{ type: "text", text: JSON.stringify(resultado) }]
      };
    }
  });

  // Ferramenta 2: Listar histórico de crises
  navigator.modelContext.registerTool({
    name: "consultar_historico_crises",
    description: "Lista os registros de crises de enxaqueca do usuário nos últimos dias.",
    inputSchema: {
      type: "object",
      properties: {
        dias: {
          type: "integer",
          minimum: 1,
          maximum: 365,
          default: 30,
          description: "Quantidade de dias retroativos para buscar."
        }
      }
    },
    async execute({ dias = 30 } = {}) {
      const resposta = await fetch(`api_crises.php?acao=listar&dias=${encodeURIComponent(dias)}`);
      const resultado = await resposta.json();

      return {
        content: [{ type: "text", text: JSON.stringify(resultado) }]
      };
    }
  });

  // Ferramenta 3: Obter resumo clínico
  navigator.modelContext.registerTool({
    name: "resumo_clinico_enxaqueca",
    description: "Retorna o total de crises, intensidade média e últimos episódios para resumo médico.",
    inputSchema: {
      type: "object",
      properties: {
        dias: {
          type: "integer",
          minimum: 1,
          maximum: 365,
          default: 30,
          description: "Período em dias para o cálculo das métricas."
        }
      }
    },
    async execute({ dias = 30 } = {}) {
      const resposta = await fetch(`api_crises.php?acao=resumo&dias=${encodeURIComponent(dias)}`);
      const resultado = await resposta.json();

      return {
        content: [{ type: "text", text: JSON.stringify(resultado) }]
      };
    }
  });
})();