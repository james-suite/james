---
id: enum-ai-task
title: Enum — AiTask
description: Valores e invariantes propostos de AiTask.
type: enum-reference
status: proposed
visibility: public
tags: james/2.0, planejamento, dados
related: planejamento-2-0, enums, migrations, ia-e-memoria, chat-central, assistente-pessoal-rag, agenda-tarefas, financas
source_refs:
updated: 2026-12-03
---

## Contrato proposto

| Case | Valor persistido | Significado |
| --- | --- | --- |
| `TagClassification` | `tag_classification` | Classificar separadamente uma transação ou item com tags específicas; quando não houver tag adequada, propor uma nova para criação e atribuição junto com a aplicação autorizada do resultado. |
| `FiscalExtraction` | `fiscal_extraction` | Extrair candidatos estruturados de documento fiscal quando um leitor determinístico não atender e o usuário permitir o envio |
| `CalendarCommand` | `calendar_command` | Interpretar um pedido explícito de agenda e preparar uma operação tipada de compromisso, sujeita à autorização da função e às confirmações do domínio |
| `TransactionDraft` | `transaction_draft` | Interpretar uma descrição natural sem documento fiscal e criar um rascunho financeiro para revisão, sem efetivar pagamentos |

| `AssistantAnswer` | `assistant_answer` | Responder pergunta no [Chat central](doc:chat-central) com ferramentas allowlisted, evidências de fontes autorizadas, citações validadas e abstenção sem evidência |
| `AssistantActionProposal` | `assistant_action_proposal` | Preparar proposta tipada de escrita por ferramenta permitida, sujeita à camada de aprovação/confiança e às Actions/Policies do domínio |

### Cases adicionais para a fase de RAG (Fase 15)

| Case candidato | Valor persistido | Significado |
| --- | --- | --- |
| `MemoryIndexing` | `memory_indexing` | Gerar/atualizar trechos, resumos e embeddings derivados para fontes que a pessoa autorizou, com rastreio de versão do modelo e do chunker. |

## Regras e transições

Os contratos de IA entram na fundação (Fase 02) e o [Chat central](doc:chat-central) mínimo entra na Fase 07 com `AssistantAnswer` e `AssistantActionProposal` (leitura primeiro, escrita só via proposta). `TagClassification`, `FiscalExtraction`, `CalendarCommand` e `TransactionDraft` completam a IA inicial (Fase 10), e `MemoryIndexing` acompanha a fase de [RAG somente leitura](doc:assistente-pessoal-rag) (Fase 15). Nenhuma tarefa autoriza escrita direta no banco, SQL arbitrário ou efetivação automática de pagamentos; toda função exige permissão explícita e pode permanecer desligada sem afetar o uso manual.
