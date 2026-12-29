---
id: hoje-revisao-guiada
title: Hoje e revisão guiada
description: Feed do dia unificado e revisão periódica opcional, sob demanda e sem streak.
type: domain-plan
status: proposed
visibility: public
tags: james/2.0, planejamento, domínio
related: planejamento-2-0, agenda-tarefas, notificacoes, financas, cartoes, procedimentos-burocraticos, chat-central, modulos-e-integracoes
source_refs:
updated: 2026-12-25
---

## Contrato

Duas superfícies leves para orientar o que pede atenção, sem criar segundo gerenciador de tarefas nem cobrança gamificada:

- **Hoje (feed do dia):** visão agregada de leitura que junta compromissos de agenda, tarefas do dia ou atrasadas, contas/faturas vencendo, janelas de aviso e lembretes dos módulos ativos. O briefing matinal (padrão 07h00, configurável) aparece aqui e via Web Push (sem envio no WhatsApp).
- **Revisão guiada (semanal opcional na tela inicial — *refinada como default delegado em 25/12/2026, reversível*):** fluxo periódico **opcional** (semanal, mensal ou sob demanda) acessível na tela inicial para destravar pendências acumuladas: **pendências/atrasadas, aprovações pendentes da IA, vencimentos próximos e memórias `pending`** (inbox de memória extraída/inferida pela IA), permitindo pular ocorrência de tarefa recorrente, encerrar o que perdeu sentido ou agendar o próximo passo. **Ritual do dono, sem push extra, sem cobrança e sem streak.**

## Banco de dados

Nenhuma tabela de domínio nova. **Hoje** e **Revisão guiada** consultam diretamente `calendar_events`, `tasks`, `financial_recurrences`, `credit_card_invoices`, `notifications`, `procedure_steps` e `asset_loans` dos módulos ativos. Preferências de horário do briefing ficam em `user_preferences`.

## Regras e limites

- Nenhum item tem status próprio no feed: concluir, adiar ou pagar atua sempre no módulo dono do dado e reflete no feed após confirmação.
- O cálculo do feed e do briefing é determinístico em código (0 tokens). IA entra apenas se a pessoa pedir síntese em linguagem natural no [Chat central](doc:chat-central).
- Ignorar ou pular uma revisão guiada não gera penalidade, aviso de atraso nem quebra de sequência.
- Cada seção separa medidas distintas (agenda, tarefas, vencimentos, financeiro) sem somar tudo num número único.
