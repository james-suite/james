---
id: assinaturas
title: Assinaturas
description: Visão sobre recorrências de Finanças com totais mensal e anual e alertas de renovação.
type: domain-plan
status: proposed
visibility: public
tags: james/2.0, planejamento, domínio, finanças
related: planejamento-2-0, financas, cartoes, notificacoes, procedimentos-burocraticos, migration-09-recurrences, migration-24-procedures, modulos-e-integracoes
source_refs:
updated: 2026-12-25
---

## Contrato

Assinaturas é uma **visão de leitura** sobre as recorrências de [Finanças](doc:financas) (`financial_recurrences` e `recurrence_occurrences`, [Migration 09](doc:migration-09-recurrences)). Não cria tabela própria nem duplica lançamentos.

- **Totais mensal e anual:** calculados em código a partir das recorrências ativas (ignorando pausadas e arquivadas), usando valores inteiros em unidade mínima (`amount_minor`) e separando moedas distintas.
- **Alertas de renovação:** cruzam a próxima ocorrência nominal com a [janela de aviso](doc:procedimentos-burocraticos) configurada no item (ex.: avisar antes do prazo de cancelamento).
- **Variação e duplicidade:** código determinístico sinaliza mudanças relevantes de valor entre ocorrências e cobranças potencialmente duplicadas, como descrito em [Chat central](doc:chat-central).
- **Doações:** fica apenas como tag normal no catálogo privado do usuário, sem tela nem regra especial.
- **Camada financeira na Agenda e logos (Decisão fechada — 25/12/2026):** assinaturas, vencimentos e visão de transações por dia aparecem como uma **camada financeira opcional com toggle liga/desliga sobre a Agenda** (estritamente dentro do James — nunca exportada para `.ics` ou Google Calendar). O logo da assinatura usa **monograma/ícone local + favicon do domínio em cache local** (sem depender de CDN externa).

## Banco de dados

Nenhuma tabela nova. A tela consulta `financial_recurrences` e `recurrence_occurrences` ([Migration 09](doc:migration-09-recurrences)) e usa o campo leve de janela de aviso previsto na [Migration 24](doc:migration-24-procedures).

## Regras e limites

- Pausar, editar valor ou encerrar uma assinatura atua sempre na recorrência de origem em Finanças; não existe estado paralelo na visão de Assinaturas.
- O aviso de renovação aponta para a recorrência e não efetiva pagamento nem cancelamento automático. O James nunca compra nem navega para cancelar ou contratar serviço.
- Assinaturas sem valor fixo conhecido exibem a lacuna em vez de fabricar média silenciosa.
- Exportação e backup acompanham as recorrências de Finanças, sem artefato duplicado.
